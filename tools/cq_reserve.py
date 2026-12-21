#!/usr/bin/env python3
# The reserve for browsers without container queries (Firefox before 110, Chrome before 105: old classroom
# whiteboards). It reads app/styles.css and writes, at its end and between two marks, a block
# «@supports not (container-type: size)» with:
#   - every declaration measured in cq units again, from --cqw, --cqh and --cqmin (a hundredth of the container, in
#     px), which app.js sets on each container in those browsers. A container cannot measure itself: what a rule
#     gives to the container's own box takes --cqw-out, --cqh-out and --cqmin-out, the measures of the container
#     around it (its custom properties are for what is inside, and keep its own);
#   - every rule of a «@container (max-width: Nrem)» or «(max-height: Nrem)» block, for the elements inside a
#     container with the class ct-cq-maxw-N or ct-cq-maxh-N, which app.js also sets;
#   - for each container, its containment, and a mark (--ct-box) so that app.js knows when it is one;
#   - on the root, the list of containers and of the widths and heights asked, which app.js reads from there.
# Nothing in that block is written by hand. Usage: python3 tools/cq_reserve.py [--check]
import os
import re
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
SHEET = os.path.join(os.path.dirname(HERE), 'app', 'styles.css')
START = '/* cq-reserve:start (written by tools/cq_reserve.py from the rules above: not by hand) */'
END = '/* cq-reserve:end */'
UNIT = re.compile(r'(?<![\w.-])(\d*\.?\d+)cq(w|h|min)\b')
OTHER = re.compile(r'[\d.]cq(i|b|max)\b')


def parse(text, i=0):
    """The sheet as a tree: ('rule', selector, declarations) and ('at', prelude, children)."""
    items, buf = [], ''
    while i < len(text):
        c = text[i]
        if c == '{':
            head = buf.strip()
            buf = ''
            if head.startswith('@') and not head.startswith(('@font-face', '@page')):
                if head.startswith('@keyframes'):
                    depth, j = 1, i + 1
                    while depth:
                        depth += {'{': 1, '}': -1}.get(text[j], 0)
                        j += 1
                    i = j
                    continue
                children, i = parse(text, i + 1)
                items.append(('at', head, children))
                continue
            j = text.index('}', i)
            items.append(('rule', head, text[i + 1:j]))
            i = j + 1
            continue
        if c == '}':
            return items, i + 1
        if c == ';' and buf.strip().startswith('@'):
            buf = ''
        else:
            buf += c
        i += 1
    return items, i


def selectors(sel):
    out, depth, cur = [], 0, ''
    for ch in sel:
        depth += {'(': 1, '[': 1, ')': -1, ']': -1}.get(ch, 0)
        if ch == ',' and depth == 0:
            out.append(cur.strip())
            cur = ''
        else:
            cur += ch
    out.append(cur.strip())
    return out


def declarations(text):
    out, depth, cur = [], 0, ''
    for ch in text:
        depth += {'(': 1, ')': -1}.get(ch, 0)
        if ch == ';' and depth == 0:
            out.append(cur.strip())
            cur = ''
        else:
            cur += ch
    out.append(cur.strip())
    return [d for d in out if d]


def subject(selector):
    """The classes of the last compound of a selector: what the rule gives its declarations to."""
    depth, last = 0, ''
    for ch in selector:
        depth += {'(': 1, '[': 1, ')': -1, ']': -1}.get(ch, 0)
        last = '' if depth == 0 and ch in ' >+~' else last + ch
    return set(re.findall(r'\.([\w-]+)', re.sub(r'\([^()]*\)', '', last)))


def build(sheet):
    tree, _ = parse(re.sub(r'/\*.*?\*/', '', sheet, flags=re.S))
    boxes, asked, lines = [], {'w': [], 'h': []}, []
    # The classes that make a box: a rule that ends in one of them speaks of the box itself.
    own = set()
    for found in re.findall(r'([^{}]+)\{[^{}]*container-type:\s*size', re.sub(r'/\*.*?\*/', '', sheet, flags=re.S)):
        for s in selectors(found.strip()):
            own |= subject(s)

    def walk(items, media, query):
        for kind, head, body in items:
            if kind == 'at':
                if head.startswith('@container'):
                    m = re.fullmatch(r'@container\s*\(\s*max-(width|height):\s*(\d+)rem\s*\)', head)
                    if not m or query:
                        sys.exit(f'cq_reserve: a container query it cannot write a reserve for: {head}')
                    side = m.group(1)[0]
                    if m.group(2) not in asked[side]:
                        asked[side].append(m.group(2))
                    walk(body, media, f'{side}-{m.group(2)}')
                elif head.startswith('@media'):
                    walk(body, media + [head], query)
                elif head.startswith('@supports not (container-type'):
                    sys.exit('cq_reserve: a reserve block written by hand is still in the sheet')
                continue
            if OTHER.search(body):
                sys.exit(f'cq_reserve: a cq unit it does not know in «{head}»')
            out = []
            for d in declarations(body):
                prop, value = [x.strip() for x in d.split(':', 1)]
                if prop == 'container-type':
                    on = value == 'size'
                    out.append('contain: size layout' if on else 'contain: none')
                    out.append(f'--ct-box: {1 if on else 0}')
                    if on and not media:
                        boxes.extend(s for s in selectors(head) if s not in boxes)
                    continue
                if UNIT.search(value) and not prop.startswith('--') and any(subject(s) & own for s in selectors(head)):
                    if not all(subject(s) & own for s in selectors(head)):
                        sys.exit(f'cq_reserve: «{head}» mixes containers and what is inside them: split the rule')
                    turned = UNIT.sub(lambda m: f'calc({m.group(1)} * var(--cq{m.group(2)}-out))', value)
                else:
                    turned = UNIT.sub(lambda m: f'calc({m.group(1)} * var(--cq{m.group(2)}))', value)
                if turned != value or query:
                    out.append(f'{prop}: {turned}')
            if not out:
                continue
            sel = head
            if query:
                sel = ', '.join(f'{s}:is(.ct-cq-max{query} *)' for s in selectors(head))
            lines.append((tuple(media), f'{sel} {{ {"; ".join(out)}; }}'))

    walk(tree, [], None)
    block = [START, '@supports not (container-type: size) {',
             f'    :root {{ --cqw: 1vw; --cqh: 1vh; --cqmin: 1vmin; --cqw-out: 1vw; --cqh-out: 1vh; --cqmin-out: 1vmin; --ct-cq-boxes: "{", ".join(boxes)}"; '
             f'--ct-cq-widths: "{" ".join(asked["w"])}"; --ct-cq-heights: "{" ".join(asked["h"])}"; }}']
    current = ()
    for media, line in lines:
        if media != current:
            block.extend('    ' * (len(current) - k) + '}' for k in range(len(current)))
            block.extend('    ' * (k + 1) + m + ' {' for k, m in enumerate(media))
            current = media
        block.append('    ' * (len(media) + 1) + line)
    block.extend('    ' * (len(current) - k) + '}' for k in range(len(current)))
    block.extend(['}', END])
    return '\n'.join(block)


def main():
    sheet = open(SHEET, encoding='utf-8').read()
    if START in sheet:
        sheet = sheet[:sheet.index(START)].rstrip('\n') + '\n'
    written = sheet.rstrip('\n') + '\n' + build(sheet) + '\n'
    if '--check' in sys.argv[1:]:
        if open(SHEET, encoding='utf-8').read() != written:
            sys.exit('cq_reserve: the reserve block of app/styles.css is not up to date: run python3 tools/cq_reserve.py')
        print('cq_reserve: up to date')
        return
    open(SHEET, 'w', encoding='utf-8').write(written)
    print(f'cq_reserve: {written.count(chr(10)) - sheet.count(chr(10))} lines written')


main()

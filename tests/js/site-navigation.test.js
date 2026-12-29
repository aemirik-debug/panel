import {test} from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync,readdirSync} from 'node:fs';
import {resolve} from 'node:path';

function *visitorLayouts(folder) {
    for (const entry of readdirSync(folder, {withFileTypes:true})) {
        const file = resolve(folder,entry.name);
        if (entry.isDirectory()) {
            if (!['admin','auth','filament','errors','livewire','mail','emails','vendor','notifications'].includes(entry.name))
                yield* visitorLayouts(file);
        } else if (file.endsWith('.blade.php')) {
            const html = readFileSync(file,'utf8');
            if (/<\/head>/i.test(html)) yield {file, html};
        }
    }
}

test('All visitor layouts use the common navigation and motion entry point, including new themes', () => {
    const layouts = [...visitorLayouts(resolve('resources/views'))];
    assert.ok(layouts.some(({file}) => file.includes('dance')));
    for (const {file,html} of layouts) {
        assert.equal(html.match(/@include\(['"]site\.motion['"]\)/g)?.length,1,
            file + ' needs the common visitor navigation and scroll behaviour in its head');
    }
    const entry = readFileSync('resources/views/site/motion.blade.php','utf8');
    assert.match(entry,/site-motion\.css/);
    assert.match(entry,/defer[^>]*site-motion\.js/);
});

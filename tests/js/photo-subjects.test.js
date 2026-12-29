import {test} from 'node:test';
import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {createHash} from 'node:crypto';
import {gunzipSync} from 'node:zlib';
import {placement} from '../../public/studio/photo-frame.js';
import {subjectFrame, foreground} from '../../public/studio/photo-subjects.js';

const defaults = {ratio:2,target:1,product:false,fallback:[0.5,0.5],available:true,boxes:[]};
const solve = input => subjectFrame({...defaults,...input});
const face = {kind:'face',l:0.79,r:0.92,t:0.2,b:0.44};
const object = {kind:'object',l:0.55,r:0.71,t:0.4,b:0.66};

test('An off-centre face keeps its headroom, with a second object protected where possible', () => {
    const scene = solve({boxes:[face,object]});
    assert.equal(scene.reason,'both');
    assert.ok(!scene.fit && scene.x>0.7);
    const portrait = solve({ratio:0.5,target:4/3,boxes:[face]});
    const p = placement(500,1000,800,600,portrait);
    assert.ok(p.top+face.t*p.height>=0 && p.top+face.b*p.height<=600);
    assert.ok(p.top+face.t*p.height>p.top+face.b*p.height-600);
});
test('A group, a wide product and a person in profile stay visible', () => {
    assert.equal(solve({boxes:[face,{...face,l:0.03,r:0.16}]}).fit,true);
    assert.equal(solve({boxes:[{...object,l:0.10,r:0.89}],product:true}).fit,true);
    assert.equal(solve({boxes:[{...face,kind:'person'}]}).reason,'people');
    assert.equal(solve({boxes:[face,{...face,kind:'person',l:0.35,r:0.97,t:0.1,b:1}]}).reason,'faces');
});
test('Flat transparent backgrounds preserve an unlabelled object. Unknown products default to fit', () => {
    const pixels = new Uint8ClampedArray(100*50*4);
    for (let y=10;y<44;y++) for(let x=68;x<86;x++) pixels[4*(100*y+x)+3]=255;
    const outline=foreground(pixels,100,50);
    assert.deepEqual(outline,{kind:'outline',l:0.68,t:0.20,r:0.86,b:0.88});
    const suggested = solve({product:true,outline});
    assert.equal(suggested.reason,'outline');
    assert.equal(suggested.fit,false);
    assert.ok(suggested.x>0.70);
    assert.equal(solve({product:true}).fit,true);
    assert.equal(solve({product:true,boxes:[face]}).fit,true);
    assert.equal(solve({available:false,outline}).fit,true);
    assert.equal(solve({boxes:[{...object,l:NaN}]}).reason,'detail');
});
test('No protected region is clipped for the supported landscape, square and portrait frames', () => {
    for(const ratio of [0.4,0.8,1,1.5,2.5]) for(const target of [4/5,1,4/3,16/9,2]) {
        for (const boxes of [[face],[object],[face,object],[face,{...face,l:0.03,r:0.15}]]) {
            const state = solve({ratio,target,boxes});
            const p = placement(900*ratio,900,600*target,600,state);
            for(const box of boxes) {
                assert.ok(p.left+p.width*box.l >= -1e-6 && p.top+p.height*box.t >= -1e-6);
                assert.ok(p.left+p.width*box.r <= 600*target+1e-6 && p.top+p.height*box.b <= 600+1e-6);
            }
        }
    }
});
test('All 5 detector assets match the verified manifest and their expected formats', () => {
    const worker = readFileSync('resources/js/photo-worker.js','utf8');
    const hashes = [...worker.matchAll(/'([\w.]+)':'([a-f0-9]{64})'/g)];
    assert.equal(hashes.length,5);
    for(const [,name,digest] of hashes){
        const bytes=readFileSync('public/studio/vision-1/'+name);
        assert.equal(createHash('sha256').update(bytes).digest('hex'),digest);
        if (name.endsWith('.bin')) {
            const raw = gunzipSync(bytes);
            if(name==='engine.bin') assert.equal(raw.subarray(1,4).toString(),'asm');
            else assert.equal(raw.subarray(4,8).toString(),'TFL3');
        }
    }
});

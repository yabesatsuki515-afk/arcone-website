/**
 * Homepage hero: a kinetic sculpture made of many thin arcs that keeps
 * re-assembling into new forms. Raw WebGL2, no dependencies.
 *
 * Every arc is one instance of the same blade mesh. The vertex shader places it
 * on a parametric form `shape(k, t, u)` (t = which arc, u = along the arc), so
 * morphing is just a staggered blend between two forms. A pearl travels through
 * the forms and is what the arcs keep gathering around.
 */

// `portrait` overrides tilt and scale on tall screens. `pearl` returns [x, y, z, radius] in the same space as the matching GLSL form.
const FORMS = [
    { tilt: [0.5, 0.1, 0.5], scale: 1.08, pearl: () => [0, 0, 0, 0.5] },
    { tilt: [-0.92, 0.12, 0.3], scale: 1, pearl: (time) => [0, 0.1 * Math.sin(time * 1.3), 0, 0.3] },
    {
        tilt: [0.12, -0.42, 0.4],
        scale: 1.04,
        portrait: { tilt: [0.12, -0.3, 1.12], scale: 1.12 },
        pearl: (time) => {
            const x = Math.sin(time * 0.55) * 1.5;

            return [x, 0.3 * Math.sin(x * 1.7 - time * 0.9) - 0.08, 0.12, 0.27];
        },
    },
    {
        tilt: [0.42, -0.42, 0.1],
        scale: 1.2,
        portrait: { tilt: [0.42, -0.42, 0.35], scale: 1.1 },
        pearl: (time) => {
            const angle = Math.PI * 3.6 - time * 0.18 + 0.12;

            return [Math.cos(angle) * 1.02, Math.sin(angle) * 1.02, -0.12, 0.3];
        },
    },
    { tilt: [0.3, 0.3, 0.1], scale: 1, pearl: (time) => [0, 0, 0.12 * Math.sin(time * 1.1), 0.3] },
];

// Scale wider forms down so they stay clear of the headline and screen edges.
const FRAME_SCALE = [1, 1, 0.68, 0.76, 0.94];
const PORTRAIT_FRAME_SCALE = [1, 1, 0.7, 0.94, 0.94];

const HOLD_SECONDS = 3.6;
const MORPH_SECONDS = 3;
const INTRO_SECONDS = 3.2;
const SHADOW_SIZE = 1024;
const FIELD_OF_VIEW = 0.56;

const SHAPE_GLSL = `
const float PI = 3.14159265;
const float TAU = 6.28318531;

uniform float uTime;
uniform float uCount;
uniform float uMorph;
uniform float uIntro;
uniform int uFrom;
uniform int uTo;
uniform mat3 uModel;
uniform vec4 uPointer;
uniform vec4 uPulse;

layout(location = 0) in vec2 aUv;

out vec3 vPos;
out vec3 vNormal;
out float vAcross;
out float vAlong;
out float vHue;

// Returns the arc position. guide.xyz points away from the core, guide.w scales the blade.
vec3 shape(int k, float t, float u, out vec4 guide) {
    float a = t * TAU;

    if (k == 0) {
        float lat = (u - .5) * PI * .93;
        float lon = a + uTime * .22 + .3 * sin(a * 3. - uTime * .35) + sin(lat) * 1.15;
        vec3 d = vec3(cos(lat) * cos(lon), sin(lat), cos(lat) * sin(lon));
        float r = 1.22 + .035 * sin(lon * 4. + uTime * .9 + lat * 2.);
        guide = vec4(d, 1.);
        return d * r;
    }

    if (k == 1) {
        float phi = a + uTime * .16;
        float th = u * TAU * .9 + phi * 2. - uTime * .5;
        vec3 radial = vec3(cos(phi), 0., sin(phi));
        vec3 d = radial * cos(th) + vec3(0., 1., 0.) * sin(th);
        float r = .46 + .1 * sin(phi * 3. - uTime * .8);
        guide = vec4(d, .95);
        return radial * 1.06 + d * r;
    }

    if (k == 2) {
        float x = (t - .5) * 3.6 + .09 * sin(a * 3. - uTime * .9);
        float ph = (u - .5) * PI * 1.12 + PI * .78 + sin(x * 1.6 - uTime * .8) * .75;
        float r = .62 + .17 * sin(x * 2.1 + uTime * .8);
        vec3 d = vec3(0., sin(ph), cos(ph));
        guide = vec4(d, 1.);
        return vec3(x, .3 * sin(x * 1.7 - uTime * .9), 0.) + d * r;
    }

    if (k == 3) {
        float th = t * TAU * 1.8 - uTime * .18;
        float r = .1 * exp(2.35 * t);
        float ph = (u - .5) * TAU * .84;
        vec3 radial = vec3(cos(th), sin(th), 0.);
        vec3 d = radial * cos(ph) + vec3(0., 0., 1.) * sin(ph);
        guide = vec4(d, .25 + r * .95);
        return radial * r + d * r * (.5 + .04 * sin(t * 40. - uTime * 2.)) - vec3(0., 0., (t - .6) * .5);
    }

    float phi = a + uTime * .1;
    vec3 ring = vec3(cos(2. * phi), sin(2. * phi), 0.);
    vec3 n = ring * cos(3. * phi) + vec3(0., 0., 1.) * sin(3. * phi);
    vec3 c = ring * .86 + n * .42;
    vec3 along = vec3(-ring.y, ring.x, 0.) * 2. * (.86 + .42 * cos(3. * phi))
        + (-ring * sin(3. * phi) + vec3(0., 0., 1.) * cos(3. * phi)) * 1.26;
    vec3 b = normalize(cross(along, n));
    float th = u * TAU * .88 + phi * 4. + uTime * .5;
    vec3 d = n * cos(th) + b * sin(th);
    guide = vec4(d, .72);
    return c + d * .235;
}

float ease(float x) {
    x = clamp(x, 0., 1.);
    return x * x * x * (x * (x * 6. - 15.) + 10.);
}

vec3 place(float t, float u, out vec4 guide) {
    vec3 p = shape(uFrom, t, u, guide);

    if (uMorph > 0.) {
        vec4 toGuide;
        vec3 q = shape(uTo, t, u, toGuide);
        float order = .5 + .5 * sin(t * TAU * 2.) * .7 + (u - .5) * .3;
        float m = ease(uMorph * 1.55 - order * .55);
        float open = sin(m * PI);
        p = mix(p, q, m);
        guide = mix(guide, toGuide, m);
        guide.xyz += vec3(1e-4, 2e-4, 3e-4);
        p += normalize(guide.xyz) * open * .3;
        float turn = open * .55;
        mat2 r = mat2(cos(turn), sin(turn), -sin(turn), cos(turn));
        p.xz = r * p.xz;
        guide.xz = r * guide.xz;
    }

    float arrive = ease(uIntro * 1.7 - t * .7);
    float spin = (1. - arrive) * 2.6;
    mat2 s = mat2(cos(spin), sin(spin), -sin(spin), cos(spin));
    p.xz = s * p.xz;
    guide.xz = s * guide.xz;
    p *= mix(2.4, 1., arrive);

    p = uModel * p;
    guide.xyz = uModel * normalize(guide.xyz);

    float near = exp(-dot(p.xy - uPointer.xy, p.xy - uPointer.xy) * 3.2) * uPointer.z;
    float ring = length(p.xy - uPulse.xy) - uPulse.z;
    float wave = exp(-ring * ring * 14.) * uPulse.w;
    p += guide.xyz * (near * .3 + wave * .34);
    guide.w *= arrive * (1. + near * .5 + wave * .6);

    return p;
}

void build() {
    float t = (float(gl_InstanceID) + .5) / uCount;
    float grow = ease(uIntro * 1.7 - t * .7);
    float u = .5 + (aUv.x - .5) * mix(.02, 1., grow);
    float v = aUv.y * TAU;
    vec4 g;
    vec4 unused;
    vec3 p = place(t, u, g);
    vec3 tangent = normalize(place(t, u + .004, unused) - place(t, u - .004, unused));
    vec3 outward = normalize(g.xyz - tangent * dot(g.xyz, tangent));
    vec3 side = cross(tangent, outward);

    float taper = pow(max(sin(aUv.x * PI), 0.), .55);
    float ripple = 1. + .38 * sin(t * TAU * 3. - uTime * 1.1 + u * 5.);
    float wide = (.004 + .115 * taper * ripple) * g.w;
    float thin = (.003 + .0135 * taper) * min(g.w, 1.2);
    vec2 c = vec2(cos(v), sin(v));

    vPos = p + outward * c.x * wide + side * c.y * thin;
    vNormal = normalize(outward * c.x * thin + side * c.y * wide);
    vAcross = c.x;
    vAlong = aUv.x;
    vHue = t;
}
`;

const BLADE_VERTEX = `#version 300 es
precision highp float;
${SHAPE_GLSL}
uniform mat4 uViewProjection;

uniform vec4 uPearl;

void main() {
    if (uPearl.w > 0.) {
        float lat = (aUv.x - .5) * PI;
        float lon = -aUv.y * TAU;
        vNormal = vec3(cos(lat) * cos(lon), sin(lat), cos(lat) * sin(lon));
        vPos = uPearl.xyz + vNormal * uPearl.w;
        vAcross = 1.;
        vAlong = 0.;
        vHue = 0.;
    } else {
        build();
    }
    gl_Position = uViewProjection * vec4(vPos, 1.);
}`;

const SHADOW_GLSL = `
uniform highp sampler2DShadow uShadow;
uniform mat4 uLightMatrix;

float hash(vec2 p) {
    return fract(52.9829189 * fract(dot(p, vec2(.06711056, .00583715))));
}

float lit(vec3 pos, float spread, float bias, int taps) {
    vec3 s = (uLightMatrix * vec4(pos, 1.)).xyz * .5 + .5;
    if (s.x < 0. || s.y < 0. || s.x > 1. || s.y > 1.) return 1.;
    float spin = hash(gl_FragCoord.xy) * 6.2831853;
    float sum = 0.;
    for (int i = 0; i < taps; i++) {
        float r = sqrt((float(i) + .5) / float(taps)) * spread;
        float a = float(i) * 2.3999632 + spin;
        sum += texture(uShadow, vec3(s.xy + vec2(cos(a), sin(a)) * r, s.z - bias));
    }
    vec2 edge = abs(s.xy - .5);
    return mix(sum / float(taps), 1., smoothstep(.36, .5, max(edge.x, edge.y)));
}
`;

const BLADE_FRAGMENT = `#version 300 es
precision highp float;
precision highp int;
${SHADOW_GLSL}
uniform vec3 uEye;
uniform vec3 uLight;
uniform float uTime;
uniform vec4 uPearl;
uniform sampler2D uLogo;
uniform float uLogoReady;

in vec3 vPos;
in vec3 vNormal;
in float vAcross;
in float vAlong;
in float vHue;
out vec4 outColor;

float box(vec3 d, vec3 center, vec3 right, vec2 size, float blur) {
    float facing = dot(d, center);
    if (facing <= 0.) return 0.;
    vec3 up = cross(center, right);
    vec2 q = abs(vec2(dot(d, right), dot(d, up)) / facing) - size;
    return smoothstep(blur, -blur, max(q.x, q.y));
}

vec3 studio(vec3 d) {
    vec3 c = mix(vec3(.02, .09, .16), vec3(.34, .56, .68), smoothstep(-.6, 1., d.y));
    c += vec3(1.9, 1.95, 2.) * box(d, normalize(vec3(-.5, .75, .5)), normalize(vec3(.83, .55, 0.)), vec2(.75, .28), .12);
    c += vec3(1.1, 1.35, 1.5) * box(d, normalize(vec3(.95, .1, .35)), normalize(vec3(-.35, 0., .95)), vec2(.18, 1.1), .1);
    c += vec3(.5, 1.2, .95) * box(d, normalize(vec3(-.9, -.25, -.1)), vec3(0., 1., 0.), vec2(.7, .16), .12);
    return c;
}

vec3 ramp(float x) {
    vec3 mint = vec3(.30, .93, .56);
    vec3 green = vec3(.0, .66, .27);
    vec3 teal = vec3(.0, .42, .46);
    vec3 blue = vec3(.0, .16, .72);
    vec3 c = mix(mint, green, smoothstep(0., .3, x));
    c = mix(c, teal, smoothstep(.3, .58, x));
    return mix(c, blue, smoothstep(.52, .95, x));
}

void main() {
    vec3 n = normalize(vNormal);
    vec3 v = normalize(uEye - vPos);
    if (dot(n, v) < 0.) n = -n;

    float shade = lit(vPos + n * .012, .0035, .0035, 6);
    float diffuse = max(dot(n, uLight), 0.) * shade;
    float through = pow(max(dot(-n, uLight), 0.), 1.5) * .35 * mix(.4, 1., shade);
    float fresnel = pow(1. - max(dot(n, v), 0.), 4.);
    float cavity = mix(.28, 1., smoothstep(-1., .7, vAcross));

    float x = .5 + dot(vPos, vec3(.27, -.25, .08)) + .1 * sin(vHue * 6.2831853 * 2. + uTime * .3);
    vec3 base = ramp(clamp(x, 0., 1.));
    vec3 film = .5 + .5 * cos(6.2831853 * (vec3(.0, .33, .62) + dot(n, v) * 1.1 + x * .5));

    vec3 reflected = studio(reflect(-v, n));
    if (uPearl.w > 0.) {
        vec3 sheen = .5 + .5 * cos(6.2831853 * (vec3(.02, .36, .6) + dot(n, v) * .9 + n.y * .25));
        vec3 pearl = mix(vec3(.93, .95, .96), sheen, .2 + .3 * fresnel) * (diffuse * .85 + .38 + .18 * n.y);
        pearl += reflected * (.12 + .7 * fresnel);
        pearl += pow(max(dot(n, normalize(uLight + v)), 0.), 220.) * 1.5 * shade;
        if (uLogoReady > 0.) {
            vec3 forward = normalize(uEye - uPearl.xyz);
            vec3 right = normalize(cross(vec3(0., 1., 0.), forward));
            vec3 up = cross(forward, right);
            float sway = sin(uTime * .65) * .12;
            vec3 turnedForward = forward * cos(sway) + right * sin(sway);
            vec3 turnedRight = right * cos(sway) - forward * sin(sway);
            vec3 surface = normalize(vNormal);
            vec2 projected = vec2(dot(surface, turnedRight), dot(surface, up));
            float facing = dot(surface, turnedForward);
            float radial = length(projected);
            float angle = atan(radial, facing);
            vec2 curved = projected * (radial > .0001 ? angle / radial : 1.);
            vec2 uv = vec2(.5 + curved.x / 1.85, .5 - curved.y / 1.85);
            vec4 logo = texture(uLogo, uv);
            if (facing > 0. && all(greaterThanEqual(uv, vec2(0.))) && all(lessThanEqual(uv, vec2(1.)))) {
                vec3 ink = pow(logo.rgb / max(logo.a, .0001), vec3(2.2));
                float lighting = .88 + .12 * mix(.55, 1., shade) * (.65 + .35 * max(dot(n, uLight), 0.));
                pearl = mix(pearl, ink * lighting, logo.a);
            }
        }
        outColor = vec4(pow(clamp(pearl, 0., 1.), vec3(1. / 2.2)), 1.);
        return;
    }

    vec3 color = base * (diffuse * 1.5 + through * 1.5 + .4 * cavity * (.75 + .5 * n.y));
    color += reflected * mix(vec3(.1), base + .12, .32) * cavity * mix(.45, 1., shade);
    color += reflected * fresnel * .55 * cavity;
    color += film * fresnel * .22 * cavity;

    vec3 h = normalize(uLight + v);
    color += vec3(1., 1., .97) * pow(max(dot(n, h), 0.), 90.) * 1.6 * shade;

    float haze = smoothstep(.4, -1.8, vPos.z);
    color = mix(color, vec3(.42, .74, .90), haze * .3);
    color += base * vec3(.10, .13, .16) * (1. - cavity * shade);
    color = color / (1. + max(color - .75, 0.) * .55);
    outColor = vec4(pow(clamp(color, 0., 1.), vec3(1. / 2.2)), 1.);
}`;

const WALL_VERTEX = `#version 300 es
precision highp float;
layout(location = 0) in vec2 aUv;
uniform mat4 uViewProjection;
out vec3 vPos;

void main() {
    vPos = vec3((aUv - .5) * 60., -2.1);
    gl_Position = uViewProjection * vec4(vPos, 1.);
}`;

const WALL_FRAGMENT = `#version 300 es
precision highp float;
precision highp int;
${SHADOW_GLSL}
uniform vec2 uResolution;
in vec3 vPos;
out vec4 outColor;

void main() {
    vec2 uv = gl_FragCoord.xy / uResolution;
    vec3 c = mix(vec3(.86, .945, .955), vec3(.985, .995, .99), smoothstep(-.1, 1., uv.y));
    c = mix(c, vec3(.80, .965, .90), smoothstep(1.1, 0., distance(uv, vec2(.02, .8))) * .55);
    c = mix(c, vec3(.74, .87, .985), smoothstep(1.1, 0., distance(uv, vec2(1., .1))) * .7);
    float s = lit(vPos, .085, .002, 28);
    c *= mix(vec3(.68, .82, .88), vec3(1.), s);
    c += (hash(gl_FragCoord.xy + 17.) - .5) / 200.;
    outColor = vec4(c, 1.);
}`;

const DEPTH_FRAGMENT = `#version 300 es
precision mediump float;
void main() {}`;

function multiply(a, b) {
    const out = new Float32Array(16);

    for (let column = 0; column < 4; column++) {
        for (let row = 0; row < 4; row++) {
            for (let k = 0; k < 4; k++) {
                out[column * 4 + row] += a[k * 4 + row] * b[column * 4 + k];
            }
        }
    }

    return out;
}

function normalize([x, y, z]) {
    const length = Math.hypot(x, y, z);

    return [x / length, y / length, z / length];
}

function cross(a, b) {
    return [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]];
}

function dot(a, b) {
    return a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
}

function lookAt(eye) {
    const z = normalize(eye);
    const x = normalize(cross([0, 1, 0], z));
    const y = cross(z, x);

    return new Float32Array([
        x[0], y[0], z[0], 0,
        x[1], y[1], z[1], 0,
        x[2], y[2], z[2], 0,
        -dot(x, eye), -dot(y, eye), -dot(z, eye), 1,
    ]);
}

function perspective(fov, aspect, near, far, shiftY, shiftX = 0) {
    const f = 1 / Math.tan(fov / 2);

    return new Float32Array([
        f / aspect, 0, 0, 0,
        0, f, 0, 0,
        shiftX, shiftY, (far + near) / (near - far), -1,
        0, 0, (2 * far * near) / (near - far), 0,
    ]);
}

function orthographic(size, near, far) {
    return new Float32Array([
        1 / size, 0, 0, 0,
        0, 1 / size, 0, 0,
        0, 0, -2 / (far - near), 0,
        0, 0, -(far + near) / (far - near), 1,
    ]);
}

function rotation(pitch, yaw, roll, scale) {
    const [cx, sx, cy, sy, cz, sz] = [
        Math.cos(pitch), Math.sin(pitch), Math.cos(yaw), Math.sin(yaw), Math.cos(roll), Math.sin(roll),
    ];

    return new Float32Array([
        cz * cy, sz * cy, -sy,
        cz * sy * sx - sz * cx, sz * sy * sx + cz * cx, cy * sx,
        cz * sy * cx + sz * sx, sz * sy * cx - cz * sx, cy * cx,
    ].map((value) => value * scale));
}

function smooth(x) {
    const c = Math.min(Math.max(x, 0), 1);

    return c * c * c * (c * (c * 6 - 15) + 10);
}

function createProgram(gl, vertexSource, fragmentSource) {
    const program = gl.createProgram();

    [[gl.VERTEX_SHADER, vertexSource], [gl.FRAGMENT_SHADER, fragmentSource]].forEach(([type, source]) => {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        gl.attachShader(program, shader);

        if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS) && !gl.isContextLost()) {
            throw new Error(gl.getShaderInfoLog(shader));
        }
    });
    gl.linkProgram(program);

    if (!gl.getProgramParameter(program, gl.LINK_STATUS) && !gl.isContextLost()) {
        throw new Error(gl.getProgramInfoLog(program));
    }

    const locations = new Map();

    return {
        program,
        at(name) {
            if (!locations.has(name)) {
                locations.set(name, gl.getUniformLocation(program, name));
            }

            return locations.get(name);
        },
    };
}

function createBlade(gl, segments, sides) {
    const vertices = [];
    const indices = [];

    for (let i = 0; i <= segments; i++) {
        for (let j = 0; j <= sides; j++) {
            vertices.push(i / segments, j / sides);

            if (i < segments && j < sides) {
                const a = i * (sides + 1) + j;
                const b = a + sides + 1;
                indices.push(a, b, a + 1, a + 1, b, b + 1);
            }
        }
    }

    return { ...createMesh(gl, vertices, indices), count: indices.length };
}

function createMesh(gl, vertices, indices) {
    const vao = gl.createVertexArray();
    gl.bindVertexArray(vao);
    gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(vertices), gl.STATIC_DRAW);
    gl.enableVertexAttribArray(0);
    gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, gl.createBuffer());
    gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, new Uint16Array(indices), gl.STATIC_DRAW);
    gl.bindVertexArray(null);

    return { vao };
}

function createShadowTarget(gl) {
    const texture = gl.createTexture();
    gl.bindTexture(gl.TEXTURE_2D, texture);
    gl.texStorage2D(gl.TEXTURE_2D, 1, gl.DEPTH_COMPONENT24, SHADOW_SIZE, SHADOW_SIZE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_COMPARE_MODE, gl.COMPARE_REF_TO_TEXTURE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_COMPARE_FUNC, gl.LEQUAL);

    const framebuffer = gl.createFramebuffer();
    gl.bindFramebuffer(gl.FRAMEBUFFER, framebuffer);
    gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.DEPTH_ATTACHMENT, gl.TEXTURE_2D, texture, 0);
    gl.drawBuffers([gl.NONE]);
    gl.readBuffer(gl.NONE);
    gl.bindFramebuffer(gl.FRAMEBUFFER, null);

    return { texture, framebuffer };
}

function createLogoCanvas(image) {
    const canvas = document.createElement('canvas');
    canvas.width = 1024;
    canvas.height = 1024;
    const ctx = canvas.getContext('2d');

    // Stack the existing mark and wordmark so the logo fits the round surface.
    const iconHeight = 500;
    const iconWidth = iconHeight * 341 / 284;
    ctx.drawImage(image, 0, 0, 341, 284, (1024 - iconWidth) / 2, 145, iconWidth, iconHeight);

    const wordWidth = 880;
    const wordHeight = wordWidth * 89 / 675;
    ctx.drawImage(image, 348, 110, 675, 89, (1024 - wordWidth) / 2, 685, wordWidth, wordHeight);

    return canvas;
}

function createScene(gl, compact, logo) {
    const blade = createProgram(gl, BLADE_VERTEX, BLADE_FRAGMENT);
    const depth = createProgram(gl, BLADE_VERTEX, DEPTH_FRAGMENT);
    const wall = createProgram(gl, WALL_VERTEX, WALL_FRAGMENT);
    const mesh = createBlade(gl, compact ? 64 : 88, compact ? 10 : 14);
    const quad = createMesh(gl, [0, 0, 1, 0, 0, 1, 1, 1], [0, 1, 2, 2, 1, 3]);
    const shadow = createShadowTarget(gl);
    const arcs = compact ? 92 : 112;
    const light = normalize([-0.5, 0.78, 0.85]);
    const lightMatrix = multiply(orthographic(2.7, 1, 11), lookAt(light.map((value) => value * 6)));

    gl.enable(gl.DEPTH_TEST);

    const logoTexture = gl.createTexture();
    let uploadedLogo = null;
    gl.activeTexture(gl.TEXTURE1);
    gl.bindTexture(gl.TEXTURE_2D, logoTexture);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, 1, 1, 0, gl.RGBA, gl.UNSIGNED_BYTE, new Uint8Array([0, 0, 0, 0]));
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    gl.activeTexture(gl.TEXTURE0);

    function setShape(target, matrix, state) {
        gl.useProgram(target.program);
        gl.uniformMatrix4fv(target.at('uViewProjection'), false, matrix);
        gl.uniformMatrix3fv(target.at('uModel'), false, state.model);
        gl.uniform1f(target.at('uTime'), state.time);
        gl.uniform1f(target.at('uCount'), arcs);
        gl.uniform1f(target.at('uMorph'), state.morph);
        gl.uniform1f(target.at('uIntro'), state.intro);
        gl.uniform1i(target.at('uFrom'), state.from);
        gl.uniform1i(target.at('uTo'), state.to);
        gl.uniform4fv(target.at('uPointer'), state.pointer);
        gl.uniform4fv(target.at('uPulse'), state.pulse);
    }

    function drawSculpture(target, state) {
        gl.bindVertexArray(mesh.vao);
        gl.uniform4f(target.at('uPearl'), 0, 0, 0, 0);
        gl.drawElementsInstanced(gl.TRIANGLES, mesh.count, gl.UNSIGNED_SHORT, 0, arcs);

        if (state.pearl[3] > 0) {
            gl.uniform4fv(target.at('uPearl'), state.pearl);
            gl.drawElementsInstanced(gl.TRIANGLES, mesh.count, gl.UNSIGNED_SHORT, 0, 1);
        }
    }

    return function render(state) {
        gl.bindTexture(gl.TEXTURE_2D, null);
        gl.bindFramebuffer(gl.FRAMEBUFFER, shadow.framebuffer);
        gl.viewport(0, 0, SHADOW_SIZE, SHADOW_SIZE);
        gl.clear(gl.DEPTH_BUFFER_BIT);
        setShape(depth, lightMatrix, state);
        drawSculpture(depth, state);

        gl.bindFramebuffer(gl.FRAMEBUFFER, null);
        gl.viewport(0, 0, state.width, state.height);
        gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
        gl.bindTexture(gl.TEXTURE_2D, shadow.texture);

        setShape(blade, state.viewProjection, state);
        if (logo.canvas && uploadedLogo !== logo.canvas) {
            gl.activeTexture(gl.TEXTURE1);
            gl.bindTexture(gl.TEXTURE_2D, logoTexture);
            gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, true);
            gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, logo.canvas);
            gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, false);
            gl.generateMipmap(gl.TEXTURE_2D);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
            gl.activeTexture(gl.TEXTURE0);
            uploadedLogo = logo.canvas;
        }
        gl.uniform1i(blade.at('uLogo'), 1);
        gl.uniform1f(blade.at('uLogoReady'), uploadedLogo ? 1 : 0);
        gl.uniformMatrix4fv(blade.at('uLightMatrix'), false, lightMatrix);
        gl.uniform3fv(blade.at('uEye'), state.eye);
        gl.uniform3fv(blade.at('uLight'), light);
        drawSculpture(blade, state);

        gl.useProgram(wall.program);
        gl.uniformMatrix4fv(wall.at('uViewProjection'), false, state.viewProjection);
        gl.uniformMatrix4fv(wall.at('uLightMatrix'), false, lightMatrix);
        gl.uniform2f(wall.at('uResolution'), state.width, state.height);
        gl.bindVertexArray(quad.vao);
        gl.drawElements(gl.TRIANGLES, 6, gl.UNSIGNED_SHORT, 0);
    };
}

export function initHero() {
    document.querySelectorAll('[data-hero]').forEach((hero) => {
        if (!hero.hasAttribute('data-hero-secondary')) {
            initHeroScene(hero);

            return;
        }

        const observer = new IntersectionObserver(([entry]) => {
            if (entry.isIntersecting) {
                observer.disconnect();
                initHeroScene(hero);
            }
        }, { rootMargin: '200px' });
        observer.observe(hero);
    });
}

function initHeroScene(hero) {
    const canvas = hero?.querySelector('canvas');

    if (!canvas) {
        return;
    }

    const header = document.getElementById('site-header');
    const headerBar = header?.firstElementChild;
    const stage = hero.querySelector('[data-hero-stage]');

    function syncHeader() {
        if (headerBar) {
            const top = parseFloat(getComputedStyle(header).paddingTop) || 0;
            hero.style.setProperty('--fv-header', `${headerBar.offsetHeight + top + 1}px`);
        }
    }

    syncHeader();

    if (headerBar) {
        new ResizeObserver(syncHeader).observe(headerBar);
    }

    const gl = canvas.getContext('webgl2', { antialias: true, alpha: false, powerPreference: 'high-performance' });

    if (!gl) {
        hero.classList.add('is-static');

        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const compact = window.matchMedia('(max-width: 767px), (pointer: coarse)').matches;

    let render;
    const logo = { canvas: null };

    try {
        render = createScene(gl, compact, logo);
    } catch (error) {
        console.error(error);
        hero.classList.add('is-static');

        return;
    }

    let pixelRatio = Math.min(window.devicePixelRatio || 1, 2);
    let time = hero.hasAttribute('data-hero-secondary') ? INTRO_SECONDS : 0;
    let previous = 0;
    let frame = 0;
    let visible = true;
    let sampledFrames = 0;
    let sampledSeconds = 0;
    let beforeReduction = null;
    let adaptive = true;
    let camera = { distance: 6, aspect: 1, shift: 0, shiftX: 0 };
    let dragging = null;

    const pointer = { x: 0, y: 0, strength: 0, targetX: 0, targetY: 0, targetStrength: 0 };
    const pulse = { x: 0, y: 0, radius: 0, strength: 0 };
    const drag = { yaw: 0, pitch: 0, velocityYaw: 0, velocityPitch: 0 };

    function resize() {
        const bounds = hero.getBoundingClientRect();
        const { width, height } = bounds;
        canvas.width = Math.max(1, Math.round(width * pixelRatio));
        canvas.height = Math.max(1, Math.round(height * pixelRatio));

        const area = stage.getBoundingClientRect();
        const aspect = width / height;
        const halfHeight = Math.max(
            1.5 * height / Math.max(1, area.height),
            1.48 * height / Math.max(1, area.width),
        );
        camera = {
            aspect,
            distance: halfHeight / Math.tan(FIELD_OF_VIEW / 2),
            shift: (area.top - bounds.top + area.height / 2) / height * 2 - 1,
            shiftX: 1 - (area.left - bounds.left + area.width / 2) / width * 2,
        };
    }

    function toWorld(event) {
        const bounds = hero.getBoundingClientRect();
        const halfHeight = camera.distance * Math.tan(FIELD_OF_VIEW / 2);

        return [
            ((event.clientX - bounds.left) / bounds.width * 2 - 1 + camera.shiftX) * halfHeight * camera.aspect,
            (1 - (event.clientY - bounds.top) / bounds.height * 2 + camera.shift) * halfHeight,
        ];
    }

    function draw() {
        const cycle = HOLD_SECONDS + MORPH_SECONDS;
        const elapsed = Math.max(time - INTRO_SECONDS, 0);
        const step = Math.floor(elapsed / cycle);
        const morph = Math.min(Math.max((elapsed - step * cycle - HOLD_SECONDS) / MORPH_SECONDS, 0), 1);
        const from = step % FORMS.length;
        const to = (step + 1) % FORMS.length;
        const blend = smooth(morph);
        const [start, end] = [from, to].map((index) => (
            camera.aspect < 0.8 ? { ...FORMS[index], ...FORMS[index].portrait } : FORMS[index]
        ));
        const tilt = start.tilt.map((value, axis) => value + (end.tilt[axis] - value) * blend);
        const frameScale = camera.aspect < 0.8 ? PORTRAIT_FRAME_SCALE : FRAME_SCALE;
        const fit = frameScale[from] + (frameScale[to] - frameScale[from]) * blend;
        const scale = (start.scale + (end.scale - start.scale) * blend) * fit;
        const distance = camera.distance * (1 + 0.05 * Math.sin(time * 0.21));
        const eye = [
            Math.sin(time * 0.17) * 0.5 + pointer.x * 0.12,
            0.25 + Math.sin(time * 0.13) * 0.3 + pointer.y * 0.12,
            distance,
        ];

        const model = rotation(
            tilt[0] + Math.sin(time * 0.31) * 0.16 + drag.pitch,
            tilt[1] + Math.sin(time * 0.23) * 0.3 + drag.yaw,
            tilt[2],
            scale,
        );
        const nextPearl = FORMS[to].pearl(time);
        const local = FORMS[from].pearl(time).map((value, axis) => value + (nextPearl[axis] - value) * blend);
        const appear = smooth((time - INTRO_SECONDS * 0.45) / 1.4);
        const pearl = [0, 1, 2].map((row) => model[row] * local[0] + model[row + 3] * local[1] + model[row + 6] * local[2]);

        render({
            time,
            from,
            to,
            morph,
            intro: Math.min(time / INTRO_SECONDS, 1),
            width: canvas.width,
            height: canvas.height,
            eye,
            viewProjection: multiply(perspective(FIELD_OF_VIEW, camera.aspect, 0.5, 40, camera.shift, camera.shiftX), lookAt(eye)),
            model,
            pearl: [...pearl, local[3] * scale * appear],
            pointer: [pointer.x, pointer.y, pointer.strength, 0],
            pulse: [pulse.x, pulse.y, pulse.radius, pulse.strength],
        });
    }

    function advance(delta) {
        const follow = 1 - Math.exp(-delta * 7);
        time += delta;
        pointer.x += (pointer.targetX - pointer.x) * follow;
        pointer.y += (pointer.targetY - pointer.y) * follow;
        pointer.strength += (pointer.targetStrength - pointer.strength) * (1 - Math.exp(-delta * 4));
        pulse.radius += delta * 2.4;
        pulse.strength *= Math.exp(-delta * 1.5);

        if (!dragging) {
            drag.velocityYaw += -drag.yaw * delta * 1.6;
            drag.velocityPitch += -drag.pitch * delta * 1.6;
            drag.velocityYaw *= Math.exp(-delta * 1.7);
            drag.velocityPitch *= Math.exp(-delta * 1.7);
            drag.yaw += drag.velocityYaw * delta;
            drag.pitch += drag.velocityPitch * delta;
        }
    }

    // Trades resolution for smoothness on devices that cannot keep up. If a lower
    // resolution does not help, the frame rate is capped elsewhere (e.g. battery
    // saver), so the sharper setting is restored.
    function adaptQuality(delta) {
        if (!adaptive || delta <= 0 || delta > 0.5) {
            return;
        }

        sampledFrames++;
        sampledSeconds += delta;

        if (sampledFrames < 45) {
            return;
        }

        const average = sampledSeconds / sampledFrames;
        sampledFrames = 0;
        sampledSeconds = 0;

        if (beforeReduction && average > beforeReduction.average * 0.9) {
            pixelRatio = beforeReduction.pixelRatio;
            adaptive = false;
            resize();
        } else if (average > 0.022 && pixelRatio > 1) {
            beforeReduction = { average, pixelRatio };
            pixelRatio = Math.max(1, pixelRatio * 0.75);
            resize();
        } else {
            beforeReduction = null;
        }
    }

    function tick(now) {
        const delta = previous ? (now - previous) / 1000 : 0;
        previous = now;
        adaptQuality(delta);
        advance(Math.min(delta, 0.05));
        draw();
        frame = requestAnimationFrame(tick);
    }

    function update() {
        cancelAnimationFrame(frame);
        previous = 0;

        if (gl.isContextLost()) {
            return;
        }

        if (reducedMotion.matches) {
            time = INTRO_SECONDS;
            draw();
        } else if (visible && !document.hidden) {
            frame = requestAnimationFrame(tick);
        } else {
            draw();
        }
    }

    hero.addEventListener('pointerdown', (event) => {
        if (event.target.closest('a')) {
            return;
        }

        [pointer.targetX, pointer.targetY] = toWorld(event);
        [pulse.x, pulse.y] = toWorld(event);
        pulse.radius = 0;
        pulse.strength = 1;
        pointer.targetStrength = 1;
        dragging = { id: event.pointerId, x: event.clientX, y: event.clientY, at: event.timeStamp };
        drag.velocityYaw = 0;
        drag.velocityPitch = 0;
    });

    window.addEventListener('pointermove', (event) => {
        const inside = hero.contains(event.target);

        if (dragging?.id === event.pointerId) {
            const elapsed = Math.max((event.timeStamp - dragging.at) / 1000, 0.008);
            const yaw = (event.clientX - dragging.x) * 0.008;
            const pitch = event.pointerType === 'mouse' ? (event.clientY - dragging.y) * 0.006 : 0;
            drag.yaw += yaw;
            drag.pitch += pitch;
            drag.velocityYaw = Math.max(-9, Math.min(9, yaw / elapsed));
            drag.velocityPitch = Math.max(-6, Math.min(6, pitch / elapsed));
            Object.assign(dragging, { x: event.clientX, y: event.clientY, at: event.timeStamp });
        }

        if (inside || dragging) {
            [pointer.targetX, pointer.targetY] = toWorld(event);
            pointer.targetStrength = 1;
        } else {
            pointer.targetStrength = 0;
        }
    }, { passive: true });

    const release = (event) => {
        if (dragging?.id === event.pointerId) {
            dragging = null;
        }

        if (event.pointerType !== 'mouse') {
            pointer.targetStrength = 0;
        }
    };

    window.addEventListener('pointerup', release);
    window.addEventListener('pointercancel', release);
    document.documentElement.addEventListener('pointerleave', () => {
        pointer.targetStrength = 0;
    });

    canvas.addEventListener('webglcontextlost', (event) => {
        event.preventDefault();
        cancelAnimationFrame(frame);
        hero.classList.remove('is-ready');
    });

    canvas.addEventListener('webglcontextrestored', () => {
        render = createScene(gl, compact, logo);
        hero.classList.add('is-ready');
        update();
    });

    const resizeObserver = new ResizeObserver(() => {
        resize();

        if (!gl.isContextLost()) {
            draw();
        }
    });
    resizeObserver.observe(hero);
    resizeObserver.observe(stage);

    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        update();
    }).observe(hero);

    document.addEventListener('visibilitychange', update);
    reducedMotion.addEventListener('change', update);

    const logoImage = new Image();
    logoImage.onload = () => {
        logo.canvas = createLogoCanvas(logoImage);

        if (!gl.isContextLost()) {
            draw();
        }
    };
    logoImage.src = hero.dataset.heroLogo;

    resize();
    hero.classList.add('is-ready');
    update();
}

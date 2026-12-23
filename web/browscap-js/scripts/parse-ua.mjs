import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);

const seconds = (start) => {
  const [sec, nano] = process.hrtime(start);

  return sec + nano / 1e9;
};

const initStart = process.hrtime();
const Browscap = require('browscap-js');
const browscap = new Browscap();
// Trigger a parse to force cache loading
browscap.getBrowser('Test String');
const initTime = seconds(initStart);

const { version } = require('browscap-js/package.json');

let hasUa = false;
const uaPos = process.argv.indexOf('--ua');
let line = '';
if (uaPos >= 0) {
  line = process.argv[uaPos + 1] ?? '';
  hasUa = true;
}

const output = {
  hasUa: hasUa,
  headers: {
    'user-agent': line,
  },
  result: {
    parsed: null,
    err: null,
  },
  parse_time: 0,
  init_time: initTime,
  memory_used: 0,
  version: version,
};

if (hasUa) {
  const start = process.hrtime();
  const r = browscap.getBrowser(line);
  const end = seconds(start);

  output.result.parsed = {
    device: {
      architecture: null,
      deviceName: r.Device_Name ?? null,
      marketingName: null,
      manufacturer: null,
      brand: r.Device_Maker ?? null,
      dualOrientation: null,
      simCount: null,
      display: {
        width: null,
        height: null,
        touch: r.Device_Pointing_Method === 'touchscreen',
        type: null,
        size: null,
      },
      type: r.Device_Type ?? null,
      ismobile: r.isMobileDevice ?? null,
      istv: null,
      bits: null,
    },
    client: {
      name: r.Browser ?? null,
      modus: r.Browser_Modus ?? null,
      version: r.Version ?? null,
      manufacturer: r.Browser_Maker ?? null,
      bits: r.Browser_Bits ?? null,
      isbot: r.Crawler ?? null,
      type: r.Browser_Type ?? null,
    },
    platform: {
      name: r.Platform ?? null,
      marketingName: null,
      version: r.Platform_Version ?? null,
      manufacturer: r.Platform_Maker ?? null,
      bits: r.Platform_Bits ?? null,
    },
    engine: {
      name: r.RenderingEngine_Name ?? null,
      version: r.RenderingEngine_Version ?? null,
      manufacturer: r.RenderingEngine_Maker ?? null,
    },
    raw: r,
  };
  output.parse_time = end;
}

output.memory_used = process.memoryUsage().heapUsed;
console.log(JSON.stringify(output, null, 2));

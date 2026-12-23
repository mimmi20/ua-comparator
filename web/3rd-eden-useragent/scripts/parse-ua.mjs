import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);

const seconds = (start) => {
  const [sec, nano] = process.hrtime(start);

  return sec + nano / 1e9;
};

const initStart = process.hrtime();
const parser = require('useragent');
// Trigger a parse to force cache loading
parser.parse('Test String');
const initTime = seconds(initStart);

const { version } = require('useragent/package.json');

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
  const r = parser.parse(line);
  // os and device are parsed lazily
  const os = r.os;
  const device = r.device;
  const end = seconds(start);

  output.result.parsed = {
    device: {
      architecture: null,
      deviceName: device.major !== '0' ? device.major : device.family !== 'Other' ? device.family : null,
      marketingName: null,
      manufacturer: null,
      brand: device.major !== '0' ? device.family : null,
      dualOrientation: null,
      simCount: null,
      display: {
        width: null,
        height: null,
        touch: null,
        type: null,
        size: null,
      },
      type: null,
      ismobile: null,
      istv: null,
      bits: null,
    },
    client: {
      name: r.family !== 'Other' ? r.family : null,
      modus: null,
      version: r.toVersion() !== '0.0.0' ? r.toVersion() : null,
      manufacturer: null,
      bits: null,
      isbot: null,
      type: null,
    },
    platform: {
      name: os.family !== 'Other' ? os.family : null,
      marketingName: null,
      version: os.toVersion() !== '0.0.0' ? os.toVersion() : null,
      manufacturer: null,
      bits: null,
    },
    engine: {
      name: null,
      version: null,
      manufacturer: null,
    },
    raw: r,
  };
  output.parse_time = end;
}

output.memory_used = process.memoryUsage().heapUsed;
console.log(JSON.stringify(output, null, 2));

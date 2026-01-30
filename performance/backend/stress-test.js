import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '2m', target: 100 },  // Below normal load
    { duration: '5m', target: 100 },
    { duration: '2m', target: 200 },  // Normal load
    { duration: '5m', target: 200 },
    { duration: '2m', target: 300 },  // Around breaking point
    { duration: '5m', target: 300 },
    { duration: '2m', target: 400 },  // Beyond breaking point
    { duration: '5m', target: 400 },
    { duration: '10m', target: 0 },   // Scale down. Recovery stage
  ],
};

const BASE_URL = __ENV.BASE_URL || 'http://localhost/api';

export default function () {
  const res = http.get(`${BASE_URL}/processes`);
  
  check(res, {
    'status is 200 or 401': (r) => r.status === 200 || r.status === 401,
    'response time < 1000ms': (r) => r.timings.duration < 1000,
  });

  sleep(1);
}

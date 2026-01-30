import http from 'k6/http';
import { check, sleep } from 'k6';

export const options = {
  stages: [
    { duration: '10s', target: 100 },  // Fast ramp-up to 100 users
    { duration: '1m', target: 100 },   // Stay at 100 users
    { duration: '10s', target: 1000 }, // Spike to 1000 users
    { duration: '30s', target: 1000 }, // Stay at 1000 users
    { duration: '10s', target: 100 },  // Quick ramp-down to 100 users
    { duration: '30s', target: 100 },  // Recover
    { duration: '10s', target: 0 },    // Ramp down to 0 users
  ],
};

const BASE_URL = __ENV.BASE_URL || 'http://localhost/api';

export default function () {
  const res = http.get(`${BASE_URL}/processes`);
  
  check(res, {
    'status is 200 or 401': (r) => r.status === 200 || r.status === 401,
  });

  sleep(1);
}

import http from 'k6/http';
import { check, sleep } from 'k6';
import { Rate } from 'k6/metrics';

// Custom metrics
const errorRate = new Rate('errors');

export const options = {
  stages: [
    { duration: '30s', target: 20 },  // Ramp up to 20 users
    { duration: '1m', target: 100 },  // Ramp up to 100 users
    { duration: '2m', target: 100 },  // Stay at 100 users
    { duration: '30s', target: 0 },   // Ramp down to 0 users
  ],
  thresholds: {
    http_req_duration: ['p(95)<500'], // 95% of requests should be below 500ms
    http_req_failed: ['rate<0.01'],   // Error rate should be less than 1%
    errors: ['rate<0.1'],             // Application errors should be less than 10%
  },
};

const BASE_URL = __ENV.BASE_URL || 'http://localhost/api';

export default function () {
  // Test authentication endpoint
  const loginRes = http.post(`${BASE_URL}/auth/login`, JSON.stringify({
    email: 'test@example.com',
    password: 'password123',
  }), {
    headers: { 'Content-Type': 'application/json' },
  });

  check(loginRes, {
    'login status is 200': (r) => r.status === 200,
    'login has token': (r) => r.json('token') !== undefined,
  }) || errorRate.add(1);

  const token = loginRes.json('token');

  if (token) {
    // Test processes endpoint
    const processesRes = http.get(`${BASE_URL}/processes`, {
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
      },
    });

    check(processesRes, {
      'processes status is 200': (r) => r.status === 200,
      'processes response time < 200ms': (r) => r.timings.duration < 200,
    }) || errorRate.add(1);

    // Test tasks endpoint
    const tasksRes = http.get(`${BASE_URL}/tasks`, {
      headers: { 
        'Authorization': `Bearer ${token}`,
        'Accept': 'application/json',
      },
    });

    check(tasksRes, {
      'tasks status is 200': (r) => r.status === 200,
      'tasks response time < 200ms': (r) => r.timings.duration < 200,
    }) || errorRate.add(1);
  }

  sleep(1);
}

import assert from 'node:assert/strict';
import test from 'node:test';
import { cashboiPath } from '../../resources/js/cashboi/path.js';

test('legacy and relative links follow the configured public prefix', () => {
  const path = (value) => cashboiPath('/cash-book', value);
  assert.equal(path('/'), '/cash-book/home');
  assert.equal(path('/cashBoi/personal#faq'), '/cash-book/personal#faq');
  assert.equal(path('pricing'), '/cash-book/pricing');
  assert.equal(path('/blog/sample'), '/cash-book/blog/sample');
  assert.equal(path('/cash-book/contact?topic=booking'), '/cash-book/contact?topic=booking');
});

test('the default prefix, anchors and external links stay valid', () => {
  assert.equal(cashboiPath('/cashBoi', '/pricing'), '/cashBoi/pricing');
  for (const url of ['#details', 'mailto:test@example.org', 'https://example.org', 'tel:1234']) {
    assert.equal(cashboiPath('/cash-book', url), url);
  }
});

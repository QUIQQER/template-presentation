// Run with Playwright available and PRESENTATION_URL pointing to a page with a visible color mode dropdown.
const assert = require('node:assert/strict');
const {test} = require('node:test');
const {chromium} = require('playwright');

test('an open color menu reflects a choice made in another tab without losing keyboard focus', async (t) => {
    const browser = await chromium.launch({executablePath: process.env.CHROMIUM_EXECUTABLE_PATH});
    t.after(() => browser.close());

    const context = await browser.newContext({viewport: {width: 1440, height: 900}});
    const first = await context.newPage();
    const second = await context.newPage();
    const url = process.env.PRESENTATION_URL;
    assert.ok(url, 'Set PRESENTATION_URL to a Presentation page with a color mode dropdown');
    await Promise.all([first.goto(url), second.goto(url)]);

    const selector = '[data-name="tpl-colorModeSwitch"][data-view="dropdown"]:visible [data-name="toggle"]:enabled';
    const toggle = first.locator(selector).first();
    await toggle.press('ArrowDown');
    const original = first.getByRole('menuitemradio', {checked: true});
    const originalLabel = await original.innerText();
    const focused = first.locator('[role="menuitemradio"]:focus');
    assert.equal(await focused.innerText(), originalLabel);

    await second.locator(selector).first().click();
    const other = second.getByRole('menuitemradio', {checked: false}).first();
    const newLabel = await other.innerText();
    await other.click();

    const selected = first.getByRole('menuitemradio', {name: newLabel.trim(), exact: true, checked: true});
    await selected.waitFor({timeout: 5000});
    assert.equal(await first.getByRole('menuitemradio', {checked: true}).count(), 1);
    assert.equal(await selected.locator('.qui-popover__indicator').isVisible(), true);
    assert.equal(await toggle.getAttribute('aria-expanded'), 'true');
    assert.equal(await focused.innerText(), originalLabel);
});

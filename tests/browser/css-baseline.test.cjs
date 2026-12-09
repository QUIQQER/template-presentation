const assert = require('node:assert/strict');
const path = require('node:path');
const {test} = require('node:test');
const {chromium} = require('playwright');

test('applies text spacing and respects both hidden states', async (t) => {
    const browser = await chromium.launch({executablePath: process.env.CHROMIUM_EXECUTABLE_PATH});
    t.after(() => browser.close());

    const page = await browser.newPage();
    await page.setContent(`
        <style>
            .card-summary { display: grid; gap: 16px; }
            .card-header > h2, .card-summary > :where(h3, p) { margin-block: 0; }
        </style>
        ${[1, 2, 3, 4, 5, 6].map(level => `
            <section class="heading-pair">
                <h${level}>Title</h${level}><p>Description</p><h${level}>Last title</h${level}>
            </section>
        `).join('')}
        <aside id="info" class="tpl-brick__inner"><h3>Information</h3><p>First</p><p>Last</p></aside>
        <aside id="intro" style="--qui-spacing: 24px"><p>Signed in</p><div>Name</div></aside>
        <header id="card" class="card-header" style="display: flex; flex-direction: column; gap: 16px">
            <h2>Card title</h2><button>Action</button>
        </header>
        <header class="card-summary"><h3>Card title</h3><p>Summary</p><button>Action</button></header>
        <section class="quiqqer-frontendUsers-profile-section" id="orders">
            <div><h2>Orders</h2></div><div style="display: grid"><p>No orders</p></div>
        </section>
        <section class="quiqqer-frontendUsers-profile-section" id="profile">
            <h2>User data</h2><label style="display: block">Name <input></label>
        </section>
        <section class="quiqqer-frontendUsers-profile-section" id="password">
            <h2>Change password</h2><div hidden>Status</div><div>Current password</div>
        </section>
        <section class="quiqqer-frontendUsers-userdata-section" id="extension">
            <header><h2>Contact</h2></header><label style="display: block">Name <input></label>
        </section>
        <section class="default-content">
            <h2 id="article">Article heading</h2>
            <p>First paragraph</p><p>Second paragraph</p>
            <figure id="figure"><img alt="Coast"></figure>
            <aside data-brickid="42"><h3>Brick</h3><p>Summary</p></aside>
        </section>
        <div hidden style="display: flex">Hidden control</div>
        <a href="#section">Find section</a>
        <section id="section" hidden="until-found">Section text</section>
    `);

    const css = path.resolve(__dirname, '../../bin/css');
    for (const file of ['variables/spacing.css', 'variables/typography.css', 'normalize.css', 'typography.css', 'style.css', 'default-content.css']) {
        await page.addStyleTag({path: path.join(css, file)});
    }

    const styles = await page.evaluate(() => {
        const style = (selector, pseudo) => getComputedStyle(document.querySelector(selector), pseudo);
        const rect = selector => document.querySelector(selector).getBoundingClientRect();
        const gap = (above, below) => rect(below).top - rect(above).bottom;
        return {
            headings: Array.from(document.querySelectorAll('.heading-pair'), pair => {
                const [heading, paragraph, last] = pair.children;
                const actual = paragraph.getBoundingClientRect().top - heading.getBoundingClientRect().bottom;
                return {
                    tag: heading.tagName,
                    expected: parseFloat(getComputedStyle(heading).fontSize) / 2,
                    actual,
                    paragraphStart: getComputedStyle(paragraph).marginBlockStart,
                    lastEnd: getComputedStyle(last).marginBlockEnd
                };
            }),
            halfH2: parseFloat(style('#profile h2').fontSize) / 2,
            halfH3: parseFloat(style('#info h3').fontSize) / 2,
            passwordGap: gap('#password h2', '#password div:last-child'),
            before: style('#info', '::before').boxSizing,
            after: style('#info', '::after').boxSizing,
            infoHeadingStart: style('#info h3').marginBlockStart,
            infoFirstGap: gap('#info h3', '#info p'),
            infoSecondGap: gap('#info p', '#info p + p'),
            infoEnd: style('#info p:last-child').marginBlockEnd,
            introGap: gap('#intro p', '#intro div'),
            cardGap: gap('#card h2', '#card button'),
            cardSummaryGap: gap('.card-summary h3', '.card-summary p'),
            cardActionGap: gap('.card-summary p', '.card-summary button'),
            ordersGap: gap('#orders h2', '#orders p'),
            profileGap: gap('#profile h2', '#profile label'),
            extensionGap: gap('#extension h2', '#extension label'),
            articleMargin: style('#article').marginBlockStart,
            articleHeadingGap: gap('#article', '#article + p'),
            articleParagraphStart: style('#article + p').marginBlockStart,
            articleParagraphGap: gap('#article + p', '#article + p + p'),
            figureIndent: style('#figure').marginInlineStart,
            embeddedGap: gap('[data-brickid] h3', '[data-brickid] p'),
            hiddenDisplay: style('[hidden=""]').display,
            findableDisplay: style('#section').display
        };
    });

    const assertGap = (actual, expected, message) => {
        assert.ok(Math.abs(actual - expected) < 0.02, `${message}: ${actual}px, expected ${expected}px`);
    };
    for (const heading of styles.headings) {
        assertGap(heading.actual, heading.expected, heading.tag);
        assert.equal(heading.paragraphStart, '0px');
        assert.equal(heading.lastEnd, '0px');
    }
    assert.equal(styles.before, 'border-box');
    assert.equal(styles.after, 'border-box');
    assert.equal(styles.infoHeadingStart, '0px');
    assertGap(styles.infoFirstGap, styles.halfH3, 'Info box');
    assert.equal(styles.infoSecondGap, 16);
    assert.equal(styles.infoEnd, '0px');
    assert.equal(styles.introGap, 24);
    assert.equal(styles.cardGap, 16);
    assert.equal(styles.cardSummaryGap, 16);
    assert.equal(styles.cardActionGap, 16);
    assertGap(styles.ordersGap, styles.halfH2, 'Orders');
    assertGap(styles.profileGap, styles.halfH2, 'Profile form');
    assertGap(styles.passwordGap, styles.halfH2, 'Password form');
    assertGap(styles.extensionGap, styles.halfH2, 'Profile extension');
    assert.equal(styles.articleMargin, '0px');
    assertGap(styles.articleHeadingGap, styles.halfH2, 'Editorial heading');
    assert.equal(styles.articleParagraphStart, '0px');
    assert.equal(styles.articleParagraphGap, 16);
    assert.equal(styles.figureIndent, '0px');
    assertGap(styles.embeddedGap, styles.halfH3, 'Embedded brick');
    assert.equal(styles.hiddenDisplay, 'none');
    assert.notEqual(styles.findableDisplay, 'none');

    await page.getByRole('link', {name: 'Find section'}).click();
    await page.locator('#section:not([hidden])').waitFor();
});

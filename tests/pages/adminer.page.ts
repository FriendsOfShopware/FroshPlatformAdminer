import type { Page, Locator, FrameLocator } from '@playwright/test';

/**
 * Page object for the Frosh Adminer administration page.
 *
 * The page calls `/api/frosh_adminer/login`, stores the Adminer credentials in
 * the session and renders the bundled Adminer in a same-origin iframe.
 */
export class AdminerPage {
    readonly page: Page;
    readonly iframe: Locator;
    readonly adminerFrame: FrameLocator;
    readonly openInNewTabButton: Locator;

    constructor(page: Page) {
        this.page = page;
        this.iframe = page.locator('.sw-page.adminer iframe');
        this.adminerFrame = page.frameLocator('.sw-page.adminer iframe');
        this.openInNewTabButton = page.getByRole('button', { name: 'Open in new tab' });
    }

    async goto(): Promise<void> {
        // The suite's AdminPage is already authenticated and on the admin SPA;
        // build an absolute admin URL so we don't double the `/admin` segment.
        const adminUrl = new URL('admin', process.env.APP_URL).href;
        await this.page.goto(`${adminUrl}#/frosh/adminer/list`);
        await this.openInNewTabButton.waitFor({ state: 'visible', timeout: 30_000 });
        await this.iframe.waitFor({ state: 'visible', timeout: 30_000 });
    }

    async openInNewTab(): Promise<Page> {
        const popupPromise = this.page.waitForEvent('popup');
        await this.openInNewTabButton.click();
        const popup = await popupPromise;
        await popup.waitForLoadState('domcontentloaded');
        return popup;
    }
}

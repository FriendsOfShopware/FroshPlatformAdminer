import { test, expect } from '@shopware-ag/acceptance-test-suite';
import { AdminerPage } from '../pages/adminer.page';

/**
 * End-to-end coverage for the FroshPlatformAdminer plugin.
 *
 * Uses the official Shopware acceptance suite, which provides an already
 * logged-in `AdminPage`. Adminer is rendered same-origin in an iframe, so the
 * tests can assert on the database UI itself.
 */
test.describe('Frosh Platform Adminer', () => {
    test('embeds Adminer authenticated against the shop database', async ({ AdminPage }) => {
        const adminer = new AdminerPage(AdminPage);
        await adminer.goto();

        await expect(adminer.iframe).toHaveAttribute('src', /\/admin\/adminer\?/);
        await expect(adminer.adminerFrame.locator('h1')).toContainText('Adminer');
        // The Shopware schema is loaded, proving the auto-login session works.
        await expect(
            adminer.adminerFrame.getByRole('navigation', { name: 'Menu' }).getByRole('link', { name: 'product', exact: true }),
        ).toBeVisible();
    });

    test('opens Adminer in a new tab', async ({ AdminPage }) => {
        const adminer = new AdminerPage(AdminPage);
        await adminer.goto();

        const popup = await adminer.openInNewTab();
        expect(new URL(popup.url()).pathname).toBe('/admin/adminer');
        await expect(popup.locator('h1')).toContainText('Adminer');
        await expect(
            popup.getByRole('navigation', { name: 'Menu' }).getByRole('link', { name: 'product', exact: true }),
        ).toBeVisible();
    });

    test('blocks anonymous access to Adminer and its login endpoint', async ({ request }) => {
        const adminerRoute = await request.get(
            new URL('admin/adminer?server=127.0.0.1&username=root&db=shopware', process.env.APP_URL).href,
        );
        expect(adminerRoute.status()).toBe(403);

        const loginRoute = await request.get(new URL('api/frosh_adminer/login', process.env.APP_URL).href);
        expect(loginRoute.status()).toBe(401);
    });
});

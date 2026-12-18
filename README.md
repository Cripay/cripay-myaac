# Cripay for MyAAC

Accept USDT, USDC and BTC for Open Tibia servers running the MyAAC website with the Gesior shop. This is a MyAAC plugin that adds Cripay as a payment option for the shop points of the Gesior Shop System: the player picks a package, pays in crypto on Cripay's checkout, and the shop points are added to the account once, after the payment is confirmed by Cripay's signed webhook. A repeated webhook never adds them twice. Payments go straight to the server owner's own wallet.

- Product page: https://cripay.app/for/myaac
- Setup guide: https://docs.cripay.app/docs/plugins/myaac
- Download: https://cripay.app/downloads/cripay-myaac.zip

## Install

1. Copy the contents of this repository (`plugins/cripay.json` and `plugins/cripay/`) into the `plugins/` folder of your MyAAC install, or upload the zip from MyAAC Admin → Plugins.
2. Create a test API key and a webhook in the Cripay console, then follow the setup guide to paste them into the module settings.
3. Test a purchase in test mode with the checkout's simulator, then switch to your live key and payout wallet.

All servers using Cripay pay a 0.5% fee per confirmed payment, with no monthly fee.

## License

MIT. See [LICENSE](LICENSE).

Cripay is not affiliated with, endorsed by or sponsored by MyAAC, Gesior or any Open Tibia project. MyAAC is named here only as the software this module is compatible with.

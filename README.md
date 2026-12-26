# Sound Machine Phone Service

Phone menu for the Sound Machine. Twilio posts to `/ivr` and gets TwiML back. The recordings are listed in `config.json`.

## How it runs

Plain PHP inside Apache. There is no Node server, port or pm2 process, and no packages to update.

- Apache settings: `apache.conf`. After changing it, copy it to `/etc/apache2/php-apps/sound-machine-phone-service.conf` on the server and reload Apache.
- Settings in `.env` (not in git): none
- Deploy: push to `main`.
- Errors: `/var/log/apache2/` on the server.
- Try it locally: `php -S localhost:8000 public/index.php`.

Created: Tue 20 Aug 2024 10:14:25 PM EDT

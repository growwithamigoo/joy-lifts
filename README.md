# Joy Lifts website

PHP 8.0+, Bootstrap 5.3. No database or build step.

Run locally: `php -S localhost:8080`, or copy this folder into MAMP's `htdocs`.

- **Business details** (phone, email, WhatsApp, address, hours, rating): `includes/config.php`
- **Lift types and their text**: `includes/lifts.php`
- **Enquiries** from the contact form: `storage/enquiries.php` (open in a text editor). The web server must be able to write to `storage/`. They are also emailed when `email` is set in the config and the server can send mail.

## Images
- `workshop-*.webp`: photos posted by Joy Lifts on its Google listing.
- All others: Unsplash, free for commercial use (unsplash.com/license). Photographers: Aalo Lens (lobby, lobby2), Derrick Treadwell (steel), Sung Jin Cho (capsule), Mahad Aamir (atrium), Vitaly Gariev (people), Arisa Chattasa (panel), Jason Dent (btn), Caroline Badran (home), Tasha Kostyuk (hosp), Craftsman Concrete Floors (ware), Yale Gurney (gold), Julia Taubitz (duo), Adhitya Sibikumar (open).

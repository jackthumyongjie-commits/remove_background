# ClearCut

AI image background removal web app powered by the **Pixelcut Background Removal API**.

Built as a student-friendly PHP project — no framework, no database, no Node.js.

Upload a photo → PHP backend calls Pixelcut → download a transparent `no-bg.png`.

> **Never upload your real Pixelcut API key to GitHub or put it in frontend JavaScript.**

## Quick start (XAMPP)

1. Place the project in `C:\xampp\htdocs\project\remove_background` (or your own `htdocs` path).
2. Open `config.php` and set your Pixelcut API key in `PIXELCUT_API_KEY`  
   (you can also copy `config.example.php` as a reference).
3. Start **Apache** in XAMPP (PHP **cURL** + **Fileinfo** required).
4. Open: http://localhost/project/remove_background/
5. Upload an image (JPG / PNG / WEBP / GIF, max **8 MB**).
6. Click **Remove Background**.
7. Preview the result and download `no-bg.png`.
8. Open **History** to view previously processed images from this browser.

Get an API key: https://www.pixelcut.ai/docs/developer-guide/getting-started/quickstart

Use the header switcher for **EN / 中文**.

## Features

- Drag-and-drop or click-to-upload images
- Live preview with file name and size
- Server-side validation (MIME, extension, size, real image content)
- Pixelcut AI background removal via PHP cURL (API key stays server-side)
- Side-by-side original vs transparent result (checkerboard preview)
- Download as `no-bg.png`
- Personal **History** page (cookie-based, no login / no MySQL)
- English / Chinese bilingual UI + User Manual
- Automatic cleanup of old temporary files
- Responsive layout for desktop and mobile
- Ready for XAMPP and basic PHP shared hosting

## Screenshots

### Home page

![ClearCut home — AI background removal upload UI](docs/screenshots/01-home.png)

*Home · History · User Manual · EN / 中文 language switcher · Drag & drop upload (JPG, PNG, WEBP, GIF up to 8 MB)*

You can add more screenshots later, for example:

```text
docs/screenshots/02-result.png
docs/screenshots/03-history.png
docs/screenshots/04-manual.png
```


## Technology stack

| Layer | Technology |
| --- | --- |
| Frontend | HTML5, CSS3, Vanilla JavaScript |
| Backend | PHP 8+, PHP cURL |
| AI | Pixelcut Background Removal API |
| Storage | Local folders (`uploads/`, `outputs/`, `data/`) |
| Database | None |

## Folder structure

```text
remove_background/
├── index.php              Main upload / process page
├── history.php            Personal processing history
├── manual.php             User manual (EN / 中文)
├── config.php             App config + Pixelcut API key
├── config.example.php     Safe example for GitHub
├── README.md
├── LICENSE                MIT License
├── .htaccess
├── docs/
│   └── screenshots/       README screenshots
├── api/
│   ├── process.php        Upload + Pixelcut processing
│   ├── download.php       Secure PNG download / preview
│   └── history.php        History list / delete / clear
├── assets/
│   ├── css/               style.css, manual.css, history.css
│   └── js/                app.js, i18n.js, history.js, manual.js
├── includes/
│   ├── header.php         Nav + language switcher
│   ├── footer.php
│   ├── helpers.php
│   ├── history.php        History helpers
│   └── lang.php           Server-side EN/ZH messages
├── uploads/               Temporary uploads (scripts blocked)
├── outputs/               Result PNGs (scripts blocked)
└── data/                  history.json (web access denied)
```

---

## 1. XAMPP setup

1. Copy the project into your XAMPP `htdocs` folder, for example:

```text
C:\xampp\htdocs\project\remove_background
```

2. Start **Apache** in the XAMPP Control Panel.
3. Enable PHP extensions in `php.ini` if needed:

```ini
extension=curl
extension=fileinfo
```

4. Edit `config.php` and set your key:

```php
$envApiKey = 'sk_your_real_key_here';
```

   Or set an environment variable:

```text
PIXELCUT_API_KEY
```

5. Make sure `uploads/`, `outputs/`, and `data/` are writable by PHP.
6. Open:

```text
http://localhost/project/remove_background/
```

### PHP built-in server (optional)

From the project folder:

```bash
php -S localhost:8000
```

Then open http://localhost:8000/

---

## 2. Get a Pixelcut API key

1. Open the Pixelcut developer quickstart:  
   https://www.pixelcut.ai/docs/developer-guide/getting-started/quickstart
2. Sign up / log in and generate an API key.
3. Put the key only in `config.php` or the `PIXELCUT_API_KEY` environment variable.

ClearCut calls:

```text
https://api.developer.pixelcut.ai/v1/remove-background
```

On localhost / XAMPP it uses **multipart file upload**, so Pixelcut does not need to reach your local URL.

Official docs:

- [Remove Background API](https://www.pixelcut.ai/docs/api-reference/remove-background)
- [Background Remover](https://www.pixelcut.ai/api/background-remover)

---

## 3. How to use

1. Open ClearCut in the browser.
2. Drag an image into the upload area, or click **Choose Image**.
3. Preview the file name and size.
4. Click **Remove Background**.
5. Wait while the image is sent to Pixelcut.
6. Compare **Original** and **Background Removed**.
7. Click **Download PNG** (`no-bg.png`).
8. Open **History** to revisit earlier results from this browser.

Supported formats: **JPG / JPEG / PNG / WEBP / GIF**  
Max size: **8 MB**

### Language (EN / 中文)

- Switch with **EN / 中文** in the header.
- Choice is saved in `localStorage` (`clearcut_lang`).
- First visit follows the browser language (`zh*` → Chinese).

---

## 4. History

After each successful removal, the result is saved to **History**.

- No login and no MySQL — identity is a browser cookie (`clearcut_vid`)
- Up to **50** items per browser, kept for **7 days**
- Preview, download, delete one item, or clear all
- Metadata lives in `data/history.json` (blocked from direct web access)

---

## 5. Shared hosting deployment

1. Upload all project files to the host.
2. Use PHP 8+ with cURL and Fileinfo enabled.
3. Configure `PIXELCUT_API_KEY`.
4. Ensure `uploads/`, `outputs/`, and `data/` are writable.
5. Test upload → remove background → download → history.

No database import is required.

---

## System flow

```text
Select image
    ↓
Browser preview
    ↓
JavaScript → api/process.php
    ↓
PHP validates + stores temp file
    ↓
PHP cURL → Pixelcut API
    ↓
Transparent PNG saved to outputs/
    ↓
History entry saved (cookie visitor)
    ↓
Preview + download no-bg.png
```

---

## Security notes

- Pixelcut API key stays on the server only
- Never commit a real key to GitHub
- Do not put the key in HTML / CSS / JavaScript
- Uploaded files get random names (original names are not trusted)
- MIME type, extension, size, and image content are validated
- `uploads/` and `outputs/` block PHP/script execution
- `data/` and `config.php` are protected from direct download where Apache allows `.htaccess`
- Download API only serves safe result IDs from `outputs/`
- User-facing errors never expose paths, keys, or stack traces

---

## Troubleshooting

### Pixelcut API does not work

- Check `PIXELCUT_API_KEY` in `config.php`
- Confirm internet access from the server
- Confirm `extension=curl` is enabled
- Check Pixelcut account credits
- Hard-refresh the browser after config changes

### Upload fails

- Raise PHP `upload_max_filesize` / `post_max_size` to at least `8M`
- Check `uploads/` write permissions
- Use a supported image type under 8 MB

### Download fails

- Confirm the result still exists in `outputs/`
- Check the result id in the URL
- Confirm `api/download.php` is reachable

### History is empty

- Complete at least one successful removal first
- Do not clear browser cookies (history is tied to `clearcut_vid`)
- Items older than 7 days are cleaned up automatically

---

## Limitations

- Pixelcut needs internet access and consumes API credits
- Processing speed depends on network / Pixelcut availability
- History is per-browser (not a shared multi-user account system)
- Extremely blurry images or weak subject/background separation may produce weaker results

---

## Browser requirements

Recent Chrome, Firefox, Edge, or Safari with JavaScript enabled (Fetch API + FormData).

---

## License

This project is licensed under the **MIT License**.

See the full license text in [`LICENSE`](LICENSE).

```
MIT License

Copyright (c) 2026 ClearCut contributors

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

# MCL Household (Android)

A small Android app that opens **https://household.mclcares.com** full screen.

- Stays signed in between app starts
- Camera for the QR scanner pages (asks for permission once)
- "From photo" / file upload on the pages
- Downloads (PDF reports) go to the phone's **Downloads** folder
- Back button goes back in the page
- Facebook, YouTube, maps, phone and e-mail links open in their own apps
- "No internet connection" screen with **Try again**

## Get the APK (no Android Studio needed)

1. Create a new repository on GitHub and upload everything in this folder (keep the folder structure, including `.github`).
2. Open the **Actions** tab → **Build APK**. It runs on every push (or press **Run workflow**).
3. When it finishes (about 3–5 minutes), open the run and download **MCL-Household-APK** at the bottom.
4. Unzip it and install **MCL-Household-debug.apk** on the phone (allow "Install unknown apps" when Android asks).

To publish a version: create a tag such as `v1.0` (Releases → Draft a new release → new tag `v1.0`). The APK is attached to that release.

## Change the website or the version

`app/build.gradle`:

```gradle
versionCode 1          // raise by 1 for every new APK you hand out
versionName '1.0'
buildConfigField 'String', 'START_URL', '"https://household.mclcares.com/"'
```

Use `"https://household.mclcares.com/household_apk/"` to open the mobile Household page directly.

## Optional: your own signing key (for updates without uninstalling)

The **debug** APK is signed with a temporary GitHub key, so a new build may need the old app removed first.
For a permanent key:

```bash
keytool -genkey -v -keystore release.jks -keyalg RSA -keysize 2048 -validity 10000 -alias mcl
base64 -w0 release.jks > release.b64      # macOS: base64 -i release.jks -o release.b64
```

GitHub → repository **Settings → Secrets and variables → Actions → New repository secret**:

| Name | Value |
|---|---|
| `KEYSTORE_BASE64` | contents of `release.b64` |
| `KEYSTORE_PASSWORD` | keystore password |
| `KEY_ALIAS` | `mcl` |
| `KEY_PASSWORD` | key password |

The next build also makes **MCL-Household.apk** (signed with your key) — hand that one out.
Keep `release.jks` and the passwords safe; never upload them to the repository.

The website can tell it runs inside the app: the browser name ends with `MCLHouseholdApp/1.0`.

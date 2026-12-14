# ListIt Mobile

One Expo React Native app for ListIt free classifieds. See `../plans/03-mobile-plan.md` and `../docs/05-mobile-app.md`.

## Run

```sh
cd mobile
npm install
cp .env.example .env
# set EXPO_PUBLIC_API_URL to your Laravel server, use your machine IP on a real phone
npx expo start
```

Scan the QR code with Expo Go on your phone. If the API is not running, the app runs on local seed data and shows "Offline - seed data" on Home.

## Screens

Home, Search, Listing Detail, Post (3 steps plus Review), Messages, Chat Thread, Profile. Bottom tab bar: Home, Search, Post, Messages, Profile.

## API

Laravel Sanctum API in `../routes/api.php`. Token is stored in `expo-secure-store` only.

## Not yet done

Push notifications, store accounts and bundle ids, live map, photo upload to S3. See `../docs/05-mobile-app.md`.

# 🚀 Unish Mobile App - Deployment Guide

This guide provides comprehensive instructions for building, testing, and deploying the Unish Mobile App to both Android and iOS platforms.

## 📋 Prerequisites

### System Requirements
- Node.js 18+
- React Native CLI
- Android Studio (for Android builds)
- Xcode 14+ (for iOS builds)
- Fastlane (for automated deployment)

### Development Environment Setup

#### macOS (for iOS development)
```bash
# Install Homebrew
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install Node.js
brew install node

# Install React Native CLI
npm install -g @react-native-community/cli

# Install Fastlane
brew install fastlane

# Install CocoaPods
brew install cocoapods
```

#### Android Development
```bash
# Install Android Studio
# Download from: https://developer.android.com/studio

# Set up Android SDK environment variables
export ANDROID_HOME=$HOME/Library/Android/sdk
export PATH=$PATH:$ANDROID_HOME/emulator
export PATH=$PATH:$ANDROID_HOME/tools
export PATH=$PATH:$ANDROID_HOME/tools/bin
export PATH=$PATH:$ANDROID_HOME/platform-tools
```

## 🏗️ Build Configuration

### Environment Variables

Create a `.env` file in the project root:

```env
# API Configuration
API_BASE_URL=https://api.unish.com/api
API_TIMEOUT=30000

# App Configuration
APP_NAME=Unish
APP_IDENTIFIER=com.unish.mobile
APP_VERSION_CODE=1
APP_VERSION_NAME=1.0.0

# Build Secrets (keep secure!)
ANDROID_KEYSTORE_PASSWORD=your_keystore_password
ANDROID_KEY_ALIAS=unish-key-alias
ANDROID_KEY_PASSWORD=your_key_password

# Apple Developer Account
APPLE_ID=your-apple-id@example.com
TEAM_ID=your-team-id

# Google Play Store
GOOGLE_PLAY_JSON_KEY=path/to/service-account.json

# Firebase (for distribution)
FIREBASE_APP_ID=your-firebase-app-id

# Slack Notifications
SLACK_WEBHOOK_URL=https://hooks.slack.com/services/...
```

### Android Configuration

#### 1. Generate Keystore
```bash
# Generate release keystore
keytool -genkey -v -keystore unish-release-key.keystore -alias unish-key-alias -keyalg RSA -keysize 2048 -validity 10000
```

#### 2. Configure Signing
Update `android/gradle.properties`:
```properties
MYAPP_UPLOAD_STORE_FILE=unish-release-key.keystore
MYAPP_UPLOAD_KEY_ALIAS=unish-key-alias
MYAPP_UPLOAD_STORE_PASSWORD=your_store_password
MYAPP_UPLOAD_KEY_PASSWORD=your_key_password
```

#### 3. Google Play Store Setup
1. Create a Google Play Console account
2. Create a new app with package name `com.unish.mobile`
3. Generate a service account JSON key
4. Store the JSON key securely

### iOS Configuration

#### 1. Apple Developer Account Setup
1. Create an Apple Developer account
2. Create app identifiers:
   - `com.unish.mobile` (Production)
   - `com.unish.mobile.staging` (Staging)
3. Create provisioning profiles
4. Generate App Store Connect API key

#### 2. Fastlane Match Setup
```bash
# Initialize fastlane match
cd ios
fastlane match init

# Store certificates (run once)
fastlane match appstore
fastlane match development
```

## 🔧 Build Commands

### Development Builds

#### Android Debug
```bash
# Install dependencies
npm install

# Clean and build
cd android && ./gradlew clean
npm run android
```

#### iOS Debug
```bash
# Install dependencies
npm install
cd ios && pod install

# Build and run
npm run ios
```

### Production Builds

#### Android Release APK
```bash
# Build APK
npm run build:android

# Or using fastlane
cd android && fastlane build_release
```

#### Android Release Bundle (AAB)
```bash
# Build AAB
cd android && ./gradlew clean bundleRelease

# Or using fastlane
cd android && fastlane build_bundle
```

#### iOS Release Build
```bash
# Build IPA
npm run build:ios

# Or using fastlane
cd ios && fastlane release
```

## 🚀 Deployment

### Automated CI/CD (GitHub Actions)

The project includes GitHub Actions workflows for automated building and deployment:

#### Triggers
- Push to `main` branch → Production deployment
- Push to `develop` branch → Staging deployment
- Pull requests → Build and test only

#### Manual Deployment
```bash
# Trigger workflow manually
gh workflow run "Build and Deploy" -f environment=production
```

### Manual Deployment

#### Android - Google Play Store

1. **Internal Testing (Beta)**
```bash
cd android
fastlane beta
```

2. **Production Release**
```bash
cd android
fastlane release
```

3. **Firebase App Distribution**
```bash
cd android
fastlane firebase
```

#### iOS - App Store

1. **TestFlight (Beta)**
```bash
cd ios
fastlane beta
```

2. **App Store Release**
```bash
cd ios
fastlane release
```

## 📱 App Store Submissions

### Google Play Store

#### Required Assets
- App icon (512x512 PNG)
- Feature graphic (1024x500 PNG)
- Screenshots (at least 2, max 8 per type)
- Short description (80 characters)
- Full description (4000 characters)
- Privacy policy URL

#### Store Listing
```json
{
  "title": "Unish - School Management",
  "shortDescription": "Complete educational management system for schools",
  "fullDescription": "Unish is a comprehensive mobile application designed for educational institutions...",
  "category": "EDUCATION",
  "contentRating": "Everyone"
}
```

### Apple App Store

#### Required Assets
- App icon (1024x1024 PNG)
- Screenshots (6.5", 5.5", iPad)
- App preview video (optional, 30 seconds max)
- Description (4000 characters max)
- Keywords (100 characters max)
- Support URL
- Marketing URL (optional)

#### App Store Connect Configuration
```xml
<!-- App Store metadata -->
<dict>
    <key>name</key>
    <string>Unish - School Management</string>
    <key>description</key>
    <string>Complete educational management system for schools, teachers, and students.</string>
    <key>keywords</key>
    <string>education,school,learning,management,teacher,student</string>
    <key>primaryCategory</key>
    <string>Education</string>
    <key>secondaryCategory</key>
    <string>Productivity</string>
</dict>
```

## 🔒 Security Considerations

### Code Signing
- Android: Use separate keystores for debug/release
- iOS: Use separate provisioning profiles for development/distribution

### API Security
- Use HTTPS for all API calls
- Implement proper token management
- Validate SSL certificates
- Use certificate pinning for production

### Environment Variables
- Never commit secrets to version control
- Use GitHub Secrets for CI/CD
- Rotate keys regularly
- Use different keys for staging/production

## 📊 Monitoring & Analytics

### Crash Reporting
```bash
# Install crash reporting
npm install @sentry/react-native

# Configure Sentry
import * as Sentry from '@sentry/react-native';
Sentry.init({
  dsn: 'your-sentry-dsn',
});
```

### Analytics
```bash
# Install analytics
npm install @react-native-firebase/analytics

# Configure Firebase Analytics
import analytics from '@react-native-firebase/analytics';
```

## 🧪 Testing

### Unit Tests
```bash
npm test
```

### Integration Tests
```bash
npm run test:e2e
```

### Device Testing
- Test on multiple Android devices (API 21+)
- Test on multiple iOS devices (iOS 12+)
- Test on tablets
- Test offline functionality

## 📚 Troubleshooting

### Common Issues

#### Android Build Issues
```bash
# Clear Gradle cache
cd android && ./gradlew clean
rm -rf ~/.gradle/caches/

# Reset Metro bundler
npm start --reset-cache
```

#### iOS Build Issues
```bash
# Clean CocoaPods
cd ios && rm -rf Pods/ && pod install

# Clean Xcode
cd ios && rm -rf build/
```

#### Fastlane Issues
```bash
# Update fastlane
fastlane update_fastlane

# Clear fastlane cache
rm -rf ~/.fastlane/
```

## 📞 Support

For deployment issues:
- Check the CI/CD logs in GitHub Actions
- Review Fastlane output for detailed error messages
- Verify all environment variables are set correctly
- Ensure certificates and provisioning profiles are valid

## 🔄 Version Management

### Version Numbering
- Use semantic versioning (MAJOR.MINOR.PATCH)
- Increment build number for each build
- Update version in both platforms

### Release Process
1. Create release branch
2. Update version numbers
3. Run full test suite
4. Create GitHub release
5. Deploy to stores
6. Monitor crash reports
7. Update documentation

---

**Happy Deploying! 🚀**

For additional help, refer to:
- [React Native Documentation](https://reactnative.dev/docs/getting-started)
- [Fastlane Documentation](https://docs.fastlane.tools)
- [Google Play Console](https://play.google.com/console)
- [App Store Connect](https://appstoreconnect.apple.com)
# Installation on Local by Flywheel

This guide is specifically for testing the TLS Web Push plugin on your Local by Flywheel WordPress installation.

## ✅ Plugin is Already Installed!

The plugin has been created at:
```
/wp-content/plugins/tls-web-push/
```

## 🚀 Step-by-Step Activation

### 1. Access WordPress Admin
1. Start your Local by Flywheel site (if not running)
2. Click "WP Admin" button in Local
3. Or visit: `https://cod.local/wp-admin/` (adjust URL to your site)
4. Login with your credentials

### 2. Activate the Plugin
1. Go to: **Plugins** in the left sidebar
2. Find: **TLS Web Push Notifications**
3. Click: **Activate**
4. You'll see: "Plugin activated" success message

### 3. Generate VAPID Keys

**Option A: Online Generator (Easiest)**
1. Open a new browser tab
2. Visit: https://web-push-codelab.glitch.me/
3. Click the blue **"Generate Keys"** button
4. You'll see two text boxes appear:
   - Application Server Keys (Public Key) - starts with "B"
   - Private Key
5. Keep this tab open (or copy keys to a text file)

**Option B: Using Terminal (Advanced)**
```bash
# Install web-push globally
npm install -g web-push

# Generate keys
web-push generate-vapid-keys
```

### 4. Configure VAPID Keys
1. In WordPress Admin, find the new **Web Push** menu item (with megaphone icon)
2. Click: **Web Push → Settings**
3. You'll see two fields:
   - **VAPID Public Key**
   - **VAPID Private Key**
4. Copy and paste your keys from step 3
5. Click: **Save Settings**
6. Success message should appear

### 5. Test Subscription
1. Open your site in a **new browser tab** or **incognito window**
2. Visit your homepage: `https://cod.local/` (or your site URL)
3. Wait about 10 seconds
4. You should see a notification prompt pop up from the bottom
5. Click: **"Allow Notifications"**
6. Browser will ask for permission - Click: **"Allow"**

### 6. Verify Subscription
1. Go back to WordPress Admin
2. Click: **Web Push → Dashboard**
3. You should see:
   - **Total Subscribers: 1**
   - **Opt-in Rate: 100%**

### 7. Send Test Notification
1. Click: **Web Push → Send Notification**
2. Fill in the form:
   ```
   Title: Test Notification
   Message: This is a test from TLS Web Push!
   URL: https://cod.local/
   Icon: (leave blank or use an image URL)
   ```
3. Click: **Send to All Subscribers**
4. Wait a few seconds
5. You should see the notification appear in your browser!

### 8. Click the Notification
1. Click on the notification that just appeared
2. It should open your site in a new tab
3. Go back to WordPress Admin
4. Click: **Web Push → Analytics**
5. You should see:
   - **Opt-In Presentations: 1**
   - **Opt-In Acceptances: 1**
   - **Notifications Sent: 1**
   - **Notification Clicks: 1**
   - **CTR: 100%**

## 🎉 Success!

If you completed all steps above, your plugin is working perfectly!

## 🧪 Additional Testing

### Test Multiple Subscribers
1. Open your site in different browsers:
   - Chrome
   - Firefox
   - Edge
   - Safari (if on macOS 13+)
2. Subscribe in each
3. Send a notification
4. Check that "Subscribers" count increases

### Test Different Notification Types
1. Go to: **Web Push → Send Notification**
2. Try the **Templates**:
   - Click "Use Template" on "New Weekly Article"
   - Customize the text
   - Send
3. Check analytics after each send

### Test Analytics Tracking
1. Send 3-5 different notifications
2. Click some, ignore others
3. Go to: **Web Push → Analytics**
4. View:
   - Which had highest CTR
   - Total engagement stats
   - Insights and recommendations

## 🔧 Troubleshooting

### "Plugin activated but I don't see Web Push menu"
- **Solution**: Refresh the page (Ctrl+R or Cmd+R)
- If still not visible, ensure you're logged in as an Administrator

### "Opt-in prompt not appearing"
- **Solution**: Check that you're not already subscribed
- Clear browser data: localStorage
- Try incognito/private browsing window
- Open browser console (F12) and check for errors

### "HTTPS error on localhost"
- **Solution**: Local by Flywheel uses HTTPS by default
- If you see SSL warnings, click "Advanced" → "Proceed anyway"
- This is normal for local development

### "Notification not showing after sending"
- **Check**: Browser notifications are enabled
  - Chrome: Settings → Privacy → Site Settings → Notifications
  - Firefox: Settings → Privacy & Security → Permissions → Notifications
- **Check**: Your site is allowed
- **Check**: Do Not Disturb is off (macOS/Windows)

### "Analytics showing 0 for everything"
- **Solution**: Make sure you:
  1. Subscribed to notifications (saw and clicked "Allow")
  2. Sent at least one notification
  3. Clicked the notification when it appeared

## 📊 Testing the Business Hypothesis

To properly test whether web push notifications work for TLS:

### Week 1: Baseline
- Get 10-20 people to subscribe
- Send 1-2 test notifications
- Check analytics

### Week 2-4: Real Content
- Send notification every Thursday with new article
- Send 1 special offer notification
- Send 1 product pack notification
- Track which type performs best

### Measure Success
After 30 days, check:
- **Opt-in Rate**: What % of visitors subscribe?
  - Good: > 20%
- **CTR**: What % of notifications are clicked?
  - Good: > 5%
- **Traffic**: Are notifications driving visitors?
  - Compare referral traffic from notifications

## 🎯 For Production Deployment

When ready to deploy to live TLS site:

### 1. Install Dependencies
```bash
cd /wp-content/plugins/tls-web-push/
composer install
```

### 2. Generate Production VAPID Keys
- Use different keys than testing
- Store private key securely
- Don't commit to Git

### 3. Test on Staging First
- Deploy to staging environment
- Test all functionality
- Verify analytics tracking
- Check on mobile devices

### 4. Deploy to Production
- Upload plugin to production
- Activate and configure
- Monitor first few notifications
- Adjust based on real data

## 📝 Next Steps

1. ✅ Complete installation (you're here!)
2. ⬜ Subscribe from multiple devices
3. ⬜ Send 3-5 test notifications
4. ⬜ Review analytics data
5. ⬜ Test notification templates
6. ⬜ Share results with business team
7. ⬜ Decide on production deployment

## 🆘 Need Help?

Check these files for more info:
- `QUICK-START.md` - Fast setup guide
- `TESTING-CHECKLIST.md` - Complete testing steps
- `HOW-IT-WORKS.md` - Technical architecture
- `README.md` - Full documentation

## 🎊 You're Ready to Test!

Everything is installed and ready. Follow the steps above and you'll be sending push notifications in less than 10 minutes!

Good luck with your testing! 🚀

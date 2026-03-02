# TLS Web Push - Quick Start Guide

## 🚀 Get Started in 5 Minutes

### 1. Activate the Plugin
- Go to WordPress Admin → Plugins
- Find "TLS Web Push Notifications"
- Click "Activate"

### 2. Generate VAPID Keys

**Quick Method (Online):**
1. Open [https://web-push-codelab.glitch.me/](https://web-push-codelab.glitch.me/)
2. Click "Generate Keys" button
3. Copy both the Public Key and Private Key

**Alternative (Command Line):**
```bash
npm install -g web-push
web-push generate-vapid-keys
```

### 3. Configure Settings
1. Go to **Web Push > Settings**
2. Paste your VAPID Public Key (starts with "B")
3. Paste your VAPID Private Key
4. Click **Save Settings**

### 4. Test It Out
1. Open your website in a new browser tab
2. Wait 10 seconds for the opt-in prompt to appear
3. Click **"Allow Notifications"**
4. Go back to WordPress Admin
5. Navigate to **Web Push > Send Notification**
6. Fill in:
   ```
   Title: Test Notification
   Message: This is working!
   URL: https://your-site.com
   ```
7. Click **Send to All Subscribers**
8. Check your browser for the notification!

### 5. Check Analytics
- Go to **Web Push > Analytics**
- See your first subscriber and notification stats!

## 📊 What Gets Measured

As requested, the plugin tracks:

### ✅ 1. Opt-In Presentations
How many users were shown the prompt to subscribe

### ✅ 2. Opt-In Acceptances  
How many users clicked "Allow" and subscribed

### ✅ 3. Notifications Received
How many users successfully received each notification

### ✅ 4. Click-Throughs
How many users clicked the notification and arrived at your site

## 💡 Use Cases for TLS

### Every Thursday - New Article
```
📝 Template: New Weekly Article
Title: "New Article: [Article Title]"
Message: "This week's article is now live!"
URL: Link to your article
```

### Special Promotions
```
🎁 Template: Special Offer
Title: "Limited Time - Save 30%!"
Message: "Exclusive offer for our subscribers"
URL: Link to offer page
```

### New Products
```
📦 Template: New Product Pack
Title: "New Product Pack Available!"
Message: "Check out our latest bundle"
URL: Link to product page
```

## 🎯 Tips for Success

1. **Don't over-send**: 1-2 notifications per week is ideal
2. **Timing matters**: Send when your audience is most active
3. **Be compelling**: Make titles attention-grabbing but honest
4. **Track & optimize**: Use analytics to see what works

## ⚠️ Important Notes

- **HTTPS Required**: Push notifications need secure connections (Local by Flywheel has this)
- **Browser Support**: Works in Chrome, Firefox, Edge, Safari 16+
- **Privacy-Friendly**: No email or personal data required
- **Test First**: Always send test notifications before major campaigns

## 🔧 For Production Use

To actually send notifications (not just test), install the web-push library:

```bash
cd wp-content/plugins/tls-web-push
composer require minishlink/web-push
```

## 📈 Measure Your Success

After a few weeks, check your analytics:

- **Good Opt-In Rate**: 20-40%
- **Good Click-Through Rate**: 5-15%
- **Excellent CTR**: 15%+

Use the insights to refine your notification strategy!

## 🆘 Need Help?

Common issues:

**"Notifications not showing"**
→ Check VAPID keys are saved in Settings

**"Can't subscribe"**
→ Ensure site is HTTPS (or localhost)

**"Low opt-in rate"**
→ Adjust timing or improve prompt message

---

**You're all set!** Start engaging your audience with timely notifications. 🎉

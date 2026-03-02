# TLS Web Push Testing Checklist

Use this checklist to test your web push notification setup on Local by Flywheel.

## Initial Setup
- [ ] Plugin activated in WordPress
- [ ] VAPID keys generated (using web-push-codelab.glitch.me)
- [ ] VAPID keys saved in Settings page
- [ ] All settings saved successfully

## Frontend Testing
- [ ] Visit website homepage
- [ ] Opt-in prompt appears (after 10 seconds)
- [ ] Can click "Allow Notifications"
- [ ] Browser shows permission dialog
- [ ] Permission granted successfully
- [ ] No console errors in browser DevTools

## Subscription Testing
- [ ] Check Web Push > Dashboard
- [ ] Total Subscribers shows 1 (or more)
- [ ] Subscription recorded in database
- [ ] Can see subscription details in admin

## Notification Sending
- [ ] Go to Web Push > Send Notification
- [ ] Fill in test notification:
  - Title: "Test Notification"
  - Message: "Testing TLS Web Push"
  - URL: Your site URL
- [ ] Preview shows correct information
- [ ] Click "Send to All Subscribers"
- [ ] Success message appears
- [ ] Notification received in browser
- [ ] Click notification opens correct URL

## Analytics Verification
- [ ] Go to Web Push > Analytics
- [ ] See "Opt-In Presentations" count
- [ ] See "Opt-In Acceptance" count
- [ ] See conversion rate calculated
- [ ] See notification sent count
- [ ] Click notification and check "Click-Through" count updates
- [ ] Top performing notifications table shows data

## Use Case Testing

### Test 1: Weekly Article Notification
- [ ] Use "New Weekly Article" template
- [ ] Customize with article title
- [ ] Send notification
- [ ] Verify received
- [ ] Check analytics updated

### Test 2: Special Offer Notification
- [ ] Use "Special Offer" template
- [ ] Customize with offer details
- [ ] Send notification
- [ ] Verify received
- [ ] Check CTR in analytics

### Test 3: Product Pack Notification
- [ ] Use "New Product Pack" template
- [ ] Customize with product info
- [ ] Send notification
- [ ] Verify received
- [ ] Track performance

## Analytics Measurement Tests

### Metric 1: Opt-In Presentations
- [ ] Clear localStorage (if testing multiple times)
- [ ] Visit site in new incognito window
- [ ] Confirm prompt appears
- [ ] Check Analytics page
- [ ] "Opt-In Presentations" count increased

### Metric 2: Opt-In Acceptance
- [ ] Allow notifications in test
- [ ] Check Analytics page
- [ ] "Opt-In Acceptance" count increased
- [ ] Conversion rate calculated correctly

### Metric 3: Notifications Received
- [ ] Send test notification
- [ ] Check "Total Sent" in Analytics
- [ ] Verify count matches subscribers
- [ ] Check individual notification stats

### Metric 4: Click-Through Tracking
- [ ] Receive notification
- [ ] Click on notification
- [ ] Browser opens correct URL
- [ ] Check Analytics page
- [ ] "Notification Clicks" count increased
- [ ] CTR percentage calculated

## Multi-Browser Testing
- [ ] Test in Chrome
- [ ] Test in Firefox
- [ ] Test in Edge
- [ ] Test in Safari (if macOS 13+)

## Different Scenarios

### Scenario: User Declines Permission
- [ ] Click "Maybe Later" on prompt
- [ ] Verify prompt doesn't reappear immediately
- [ ] Check localStorage flag set

### Scenario: Multiple Subscribers
- [ ] Subscribe from 2+ different browsers/devices
- [ ] Dashboard shows correct subscriber count
- [ ] Send notification
- [ ] All subscribers receive it
- [ ] Analytics show correct "Sent" count

### Scenario: Long-form Content
- [ ] Create notification with long title (60+ chars)
- [ ] Create notification with long message (150+ chars)
- [ ] Preview shows truncation properly
- [ ] Notification displays correctly in browser

## Performance Testing
- [ ] Dashboard loads quickly
- [ ] Analytics page loads without delays
- [ ] No PHP errors in WordPress debug.log
- [ ] No JavaScript errors in console
- [ ] Send notification completes in reasonable time

## Production Readiness
- [ ] Install composer dependencies (composer install)
- [ ] Verify web-push library installed
- [ ] Test actual notification sending (not simulated)
- [ ] Verify HTTPS on production domain
- [ ] Test on production environment

## Reporting & Validation

### Answer Key Questions:
1. **How many users have been presented with the prompt to opt in?**
   - [ ] Check Analytics > Opt-In Presentations

2. **How many users receive a notification?**
   - [ ] Check Analytics > Total Sent (per notification)

3. **How many users arrive at the website from a notification?**
   - [ ] Check Analytics > Total Clicks
   - [ ] Check CTR percentage

## Notes & Issues
```
Document any issues or observations here:

1. _______________________________________________
2. _______________________________________________
3. _______________________________________________
```

## Success Criteria
- [x] All setup steps completed
- [x] Notifications sending successfully
- [x] All 4 key metrics tracking correctly
- [x] No critical errors
- [x] Dashboard displays accurate data
- [x] Ready for business team review

---

**Testing Date:** _______________  
**Tested By:** Varun Kumar  
**Status:** ☐ Passed ☐ Failed ☐ Needs Review

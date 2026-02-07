Mobile QA & Responsiveness Checklist

1. Run Lighthouse mobile audit locally (Chrome):

```bash
# open the app in Chrome (serve frontend locally)
# then run lighthouse for the URL
npx lighthouse http://127.0.0.1:5173 --only-categories=performance,accessibility,best-practices --preset=mobile --output html --output-path=./lighthouse-mobile.html
```

2. Visual checks:
- Verify responsive breakpoints (320px, 375px, 414px, 768px)
- Check key screens: login, customer dashboard, admin dashboard, manager dashboard
- Ensure tappable targets are >= 44px and fonts are readable

3. Touch navigation:
- Test primary CTAs, bottom nav, and modal dialogs on mobile
- Confirm forms (login/register) work with soft keyboard

4. Network throttling:
- Test under Slow 3G to ensure critical UI shows loading states

5. Report:
- Save Lighthouse reports and note failures for priority fixes.

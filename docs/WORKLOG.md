# ITANOH Work Log (Chat Session Scan)

Last updated: 2026-12-21  
Rule for DB: **existing live tables/columns stay as-is**. Only **ADD** new tables/columns. Always keep a migration + SQL when schema is added. Do **not** run schema changes on the live/old DB unless asked.

---

## DB schema added (safe / additive only)

| Change | Type | Purpose |
|--------|------|---------|
| `post_comment.parent_id` | COLUMN + index | Nested comment replies |
| `comment_reaction` | NEW TABLE | Emoji reactions on comments |
| `story_reaction` | NEW TABLE | Emoji reactions on stories |
| `users.account_privacy` | COLUMN | `public` (default) / `private` account |
| `product.seller_id` / `seller_type` / `approval_status` | COLUMN | Marketplace seller + approval |
| `customer_order.notify_sent` | COLUMN | Order mail already sent |
| `customer_order.placed_at` | COLUMN | Order placed datetime |
| `story_comment` | NEW TABLE | Story comments + `parent_id` replies |
| `story_comment_reaction` | NEW TABLE | Emoji reactions on story comments |
| `story_removed` | NEW TABLE | Deleted/expired story tombstones for chat |

### Migration files
- `app/Database/Migrations/2025-12-18-063000_AddCommentStoryReactions.php`
- `app/Database/Migrations/sql/2025-12-18_comment_story_reactions.sql` (manual/live SQL)
- `app/Database/Migrations/2026-12-18-070000_AddAccountPrivacy.php`
- `app/Database/Migrations/sql/2026-12-18_account_privacy.sql` (manual/live SQL)
- `app/Database/Migrations/2026-12-21-100000_AddMarketplaceSeller.php`
- `app/Database/Migrations/sql/2026-12-21_marketplace_seller.sql` (manual/live SQL)
- `app/Database/Migrations/2026-12-21-101000_AddOrderNotifyAndPlacedAt.php`
- `app/Database/Migrations/sql/2026-12-21_order_notify_placed_at.sql` (manual/live SQL)
- `app/Database/Migrations/2026-12-21-102000_AddStoryComments.php`
- `app/Database/Migrations/sql/2026-12-21_story_comments.sql` (manual/live SQL)
- `app/Database/Migrations/2026-12-21-103000_AddStoryRemoved.php`
- `app/Database/Migrations/sql/2026-12-21_story_removed.sql` (manual/live SQL)

### How to apply
```bash
php spark migrate
```
Or run the `.sql` file in phpMyAdmin / MySQL on live.

Runtime code still has `CREATE TABLE IF NOT EXISTS` / `SHOW COLUMNS` fallbacks so local keeps working even before migrate.

---

## Feature / UI work done in this chat arc

### 0b) Account privacy public/private (2026-12-18)
- Default: all accounts **public**.
- Settings → toggle Private; private = only friends see posts / search / stories.
- Public: posts in everyone’s feed + searchable.
- Stories (FB/IG style): home tray = **friends only**; non-friend can open story only from profile after search (public accounts).
- Story audience picker deferred.
- Files: `privacy_helper.php`, `PostController::fetchpostData`, `StoryController`, `Home` search/profile + `update_account_privacy`, `friends-profile.php`, `setting.php`, routes, migration/SQL.

### 0) Facebook-style post reactions + Add Friend UX (2026-03-18)
- Post Like hover/long-press picker: like / love / haha / wow / sad / angry.
- Reuses existing `post_like.val` (varchar) — no schema change (`1` = like, `0` = off, names for others).
- Click reaction summary → modal list of who reacted (filter tabs).
- Friends lists paginate **10** at a time; Add Friend optimistic “Demande envoyée / Sent” feedback.
- Files: `PostController` (`add_like`, `get_post_likes`), `partials/post_react_foot.php`, `load_more_page_post.php`, `footer.php`, `itanoh.css`, `Home.php`, `friends.php`, `home.php`, routes/filters.

### 1) Friends / AMIES sidebar
- Friends sidebar redesign and behavior polish (AMIES).

### 2) Videos / Groups / Events pages
- Overhaul and French labels where touched.
- Groups page MySQL 8 fix: backtick `` `groups` `` (reserved keyword on live).
  - Files: `GroupController.php`, `GrouplistController.php`, `UserlistController.php`.

### 3) Chats overhaul
- Pagination / search / mobile toggle.
- Fix overlap, header under nav, mobile bottom nav, composer.
- Right profile name + open latest chat + scroll load older messages.
- Files heavily touched: `ChatController`, chats views, routes, `itanoh.css`.

### 4) Post media display
- Keep fixed height (380/300/250 by breakpoint).
- Show full photo with `object-fit: contain` (no crop / no taller posts).

### 5) Comments (Instagram-style)
- Comment emoji reactions (`comment_reaction`).
- Reply-to-comment via `parent_id`.
- Smooth optimistic UI for post / reply / react.
- Single reaction display (chips + smile picker; no duplicate heart).
- Scrollbar only while scrolling (not always over emoji).
- Faster load (removed artificial delays).
- Files: `CommentController`, `PostController::add_comment`, `home.php` JS, `itanoh.css`.

### 6) Stories
- Story reactions (`story_reaction`).
- Overlay redesign: user header top; views + reacts one bottom footer (views were stuck middle because of flex `space-between` with 3 children).
- Views button: eye icon + count only (no "views" text).
- Close button vs 3-dot overlap fixed (menu beside name; close top-right).
- Reaction only in bottom bar (count badge on emoji; no floating duplicate chip).
- Files: `view-story.php`, `story_bottom_bar.php`, `story_react_bar.php`, `StoryController`, `style.css`, `itanoh.css`, `home.php` JS.

### 7) Email (register / forgot / activation)
- `.env` Gmail SMTP credentials wired.
- Hardcoded old SMTP removed; `Home::configureSmtpMailer()` reads `email.*` from `.env`.
- `app/Config/Email.php` loads env values.
- SMTP tested successfully with Gmail app password.
- Files: `.env`, `Home.php`, `Email.php`.

### 8) Verify banner UX (home)
- Click **Cliquez ici** → banner immediately switches to wait/spinner.
- After mail send → success banner (inbox/spam note); on fail → retry.
- Files: `include/verify-reminder.php`, `include/footer.php`, `include/footer2.php`, `itanoh.css`, `Home::get_verify_mail` (session close early).

### 9) Profile image upload + auth wait UX
- Bug: `assets/js/profile.js` had hardcoded `BASE_URL = https://itanoh.com/` (broke localhost uploads).
- Fix: global `ITANOH_BASE_URL` from `header.php`; CSRF append fixed; upload wait toasts.
- `Home::profile_pic` / `cover_pic` mkdir + safer responses.
- Login / signup / forgot: submit button shows “Veuillez patienter…” while processing.
- Files: `header.php`, `profile.js`, `Home.php`, `login.php`, `signup.php`, `forget-password.php`.

### 10) Performance scan (uploads + whole app lag)
Root causes found:
1. `VisitorCountFilter` on almost every request: DELETE + SELECT + **curl to ip-api.com (up to 5s)** — made every page/upload feel stuck.
2. `footer.php` called `update-login-time` on **every mousemove** (AJAX flood + session lock).
3. Polling too aggressive: `navdynamic` 1s, `notify` 3s, chat 2s.
4. Debug toolbar on upload/AJAX endpoints.

Fixes:
- Rewrite `VisitorCountFilter` (session once/day, no external API, rare cleanup).
- Throttle login ping (60s / 2min).
- Polling → 12–15s (chat 4s).
- Exclude uploads/hot AJAX from toolbar + visitor filter.
- Files: `VisitorCountFilter.php`, `Filters.php`, `footer.php`, `footer2.php`, `Home::update_login_time`.

---

## Key routes / endpoints added or used

- `POST /add-comment` (supports `parent_id`)
- `POST /add-comment-reaction`
- `POST /add-story-reaction`
- `GET /comment_from_ajax` (nested comments + reactions)
- Forgot / register / activation mail via PHPMailer + `.env`

---

## Important CSS / view files

- `assets/css/itanoh.css` — main redesign (chats, comments, stories, groups UI)
- `assets/css/style.css` — story modal close / pagination / box height
- `app/Views/home.php` — comment/story AJAX UX
- Story views: `view-story.php`, `story_bottom_bar.php`, `story_react_bar.php`

---

## Live deploy notes (from this chat)

| Issue | Fix file(s) |
|-------|-------------|
| `/group` SQL error near `groups` | `GroupController.php` (+ optional Grouplist/Userlist) |
| Mail not sending | `.env` + `Home.php` + `Email.php` |
| Comment/story reactions | migrate SQL above + related controllers/views/css |

---

## Policy going forward

1. **Do not change** existing live columns/table meanings.
2. **May add** new tables/columns only.
3. Every schema add must include:
   - CI4 migration under `app/Database/Migrations/`
   - Matching SQL under `app/Database/Migrations/sql/`
   - A short entry in this `docs/WORKLOG.md`
4. Prefer backticks for reserved names (e.g. `` `groups` ``) on MySQL 8 live.

---

## Pending / next (mentioned, not finished in last mail turn)

- Marketplace page: make dynamic from admin products (user had added 2 products; still static on front).

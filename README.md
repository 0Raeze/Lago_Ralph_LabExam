# Login and Registration System

Laboratory Examination project implementing a Login and Registration UI designed in Figma and developed with PHP, HTML, CSS, and JavaScript.

## Figma Design Link
- [View Public Figma Design]([https://www.figma.com/make/gVx0NM0ybPyDm0yiRmgXJ8/Student-Portal?t=8Qu2lykek6WibAQJ-1](https://www.figma.com/make/gVx0NM0ybPyDm0yiRmgXJ8/Student-Portal?t=8Qu2lykek6WibAQJ-20&fullscreen=1))

## Features
- **UI/UX Design:** StudentPortal interface matching the Figma prototype.
- **Navigation:** Seamless switching between Login (`index.php`) and Registration (`register.php`).
- **Validation & Form Handling:**
  - Required field checks on all inputs
  - Email format validation (`FILTER_VALIDATE_EMAIL`)
  - Password strength rules (minimum 8 characters, at least 1 uppercase letter and 1 number)
  - Password confirmation matching
  - Input sanitization (`htmlspecialchars`) and secure password hashing (`password_hash` / `password_verify`)
- **Screen Recording:** Included in this repository (`demo.mp4`).

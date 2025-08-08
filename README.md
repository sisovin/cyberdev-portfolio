# CyberDev Portfolio

A modern, cyberpunk-themed developer portfolio built with **PHP 8.3.x**, **PDO MySQL**, and **Tailwind CSS**. This project showcases a responsive, interactive, and visually striking portfolio with advanced features and modular architecture.

---

## 🚀 Features

- **Tailwind CSS Setup**: Utility-first CSS for rapid UI development.
- **Cyberpunk Aesthetic**: Dark theme, neon accents, and immersive visuals.
- **Responsive Design**: Seamless experience across all devices and screen sizes.
- **Smooth Animations**: Interactive elements with fluid transitions.
- **Professional Data Tables**: Sortable and filterable tables for data presentation.
- **Status Badges**: Color-coded badges for status indication.
- **Action Menus**: Quick management actions for portfolio items.
- **Custom Fonts**: Integrated for a unique, futuristic look.
- **Modular Components**:
  - Navbar
  - Logo
  - Home Page
  - Animated Text
  - Footer
  - Hire Me Circular Text
  - About Page
  - Skills
  - Experience & Education
  - Projects
  - Articles
- **Dark Mode**: Persistent dark mode with neon highlights, enabled on refresh.
- **Optimized Images**: Next.js-inspired image optimization (manual in PHP).
- **Page Transitions**: Smooth transitions between pages.
- **Best Practices**: Tips and notes for maintainability and extensibility.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8.3.x (modular, OOP), PDO for MySQL database access
- **Frontend**: Tailwind CSS, custom CSS, vanilla JS for interactivity
- **Database**: MySQL (see `database/schema.sql`)
- **Assets**: Custom fonts, SVGs, and images

---

## 📦 Project Structure

```
portfolio/
├── assets/
│   └── css/
│       └── custom.css
├── components/
│   ├── aboutpage.php
│   ├── animated_text.php
│   ├── articlespage.php
│   ├── circular_text.php
│   ├── footer.php
│   ├── homepage.php
│   ├── navbar.php
│   ├── projectspage.php
│   ├── skill_bar.php
│   └── status_badge.php
├── config/
│   └── db.php
├── database/
│   └── schema.sql
├── index.php
└── README.md
```

---

## ⚡ Getting Started

### 1. **Clone the Repository**

```sh
git clone https://github.com/sisovin/cyberdev-portfolio.git
cd cyberdev-portfolio
```

### 2. **Install Dependencies**

- **Tailwind CSS**: Install via npm (recommended) or CDN.
- **Fonts**: Download and place in `assets/fonts/`.
- **PHP Extensions**: Ensure PDO and MySQL extensions are enabled.

### 3. **Database Setup**

- Import the schema:

```sh
# In phpMyAdmin or MySQL CLI
source database/schema.sql
```

- Configure your database credentials in `config/db.php`.

### 4. **Configure Tailwind CSS**

- If using npm:
  - `npm install`
  - `npx tailwindcss -i ./assets/css/custom.css -o ./assets/css/tailwind.css --watch`
- Or use CDN in your HTML head for quick setup.

### 5. **Run Locally**

- Place the project in your web server's root (e.g., `htdocs` for XAMPP).
- Start Apache and MySQL via XAMPP.
- Visit `http://localhost/portfolio` in your browser.

---

## 🧩 Module Overview

- **Navbar**: Responsive, sticky, with logo and navigation links.
- **Logo**: SVG or image, cyberpunk-styled.
- **Home Page**: Animated intro, call-to-action, and hero section.
- **Animated Text**: Neon-glow text with smooth animation.
- **Footer**: Social links, copyright, and contact.
- **Hire Me Circular Text**: Rotating text effect for call-to-action.
- **About Page**: Bio, profile image, and highlights.
- **Skills**: Progress bars, grouped by category.
- **Experience & Education**: Timeline or cards for history.
- **Projects**: Cards or table with images, links, and actions.
- **Articles**: List or cards with summaries and links.
- **Status Badges**: Color-coded for project/article status.
- **Action Menus**: Dropdowns for edit/delete/other actions.
- **Dark Mode**: Toggle with persistent state (localStorage).
- **Page Transitions**: Fade/slide effects between pages.

---

## 🎨 Customization

- **Colors & Theme**: Edit Tailwind config or custom CSS for neon colors.
- **Fonts**: Replace or add fonts in `assets/fonts/` and update CSS.
- **Modules**: Add or remove PHP components in `components/`.
- **Images**: Place optimized images in `assets/images/`.

---

## 📝 Tips & Notes

- Use semantic HTML for accessibility.
- Keep PHP logic separate from presentation (MVC pattern recommended).
- Use prepared statements with PDO for security.
- Test responsiveness on multiple devices.
- Use Tailwind's utility classes for rapid prototyping.
- For dark mode, use `localStorage` to persist user preference.
- Optimize images manually or with PHP libraries.
- Modularize code for easier maintenance and scalability.

---

## 📄 License

MIT License. See [LICENSE](LICENSE) for details.

---

## 🙏 Acknowledgements

- [Tailwind CSS](https://tailwindcss.com/)
- [Google Fonts](https://fonts.google.com/)
- [Cyberpunk Design Inspiration](https://dribbble.com/tags/cyberpunk)

---

> **CyberDev Portfolio** — Stand out with a futuristic, professional portfolio!

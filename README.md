# Traction Ideas Feedback Wall

A community feedback wall where users can post suggestions, upvote ideas, and admins can manage and resolve them.

---

## 🚀 Features
- Role-based access: Guest, User, Admin
- Add, Edit, Delete suggestions
- Upvote (1 per user/session)
- Admin can Resolve / Unresolve / Delete any suggestion
- Secure Login / Logout
- Clean and responsive UI (Bootstrap)
- Passwords hashed using bcrypt
- Database validation and ownership checks

---

## 🧰 Tech Stack
**Frontend:** HTML, CSS (Bootstrap), JavaScript  
**Backend:** PHP (no frameworks)  
**Database:** MySQL (via XAMPP)

---

## 🗄️ Database Setup
1. Open **phpMyAdmin**
2. Create database: `traction_ideas`
3. Import the file `traction_ideas.sql` from this project
4. Done ✅

---

## 🔑 Login Credentials

### 👑 Admin
- Email: **admin@traction.com**
- Password: **admin123**

### 👤 Demo User
- Email: **user@traction.com**
- Password: **user123**

---

## 💻 Local Setup
1. Install **XAMPP**
2. Copy the folder to:
3. Start **Apache** and **MySQL**
4. Import database (`traction_ideas.sql`)
5. Visit:

---

## ⚙️ Folder Structure


---

## 🧩 Roles & Permissions
| Role | Can Add | Can Edit | Can Delete | Can Resolve | Can Upvote |
|------|----------|----------|-------------|--------------|-------------|
| Guest | ❌ | ❌ | ❌ | ❌ | ✅ (1 per session) |
| User  | ✅ | ✅ (own) | ✅ (own) | ❌ | ✅ |
| Admin | ✅ | ✅ (own only) | ✅ (any) | ✅ | ✅ |

---

## 📸 Optional (Add Screenshots)
Add screenshots of:
- Home page  
- Add Suggestion page  
- Admin Dashboard  

---

## 📝 Notes
- Passwords stored securely using `password_hash()`
- Prepared statements used for SQL queries
- Inputs sanitized and HTML escaped
- AJAX used for upvotes
- Responsive design with Bootstrap

---

**Developed by:** *Hemlata*  
For: *Web Developer Internship Assignment*

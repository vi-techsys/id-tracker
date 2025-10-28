# 🔐 Secure QR Verification & Password Management System

A lightweight PHP project that allows users to **generate, verify, and manage secure QR codes** tied to unique GUIDs, alongside a **secure password change interface**.  
This project demonstrates clean, modern PHP practices with URL-based GUID verification and dynamic QR generation using **QRCode.js**.

---

## 🚀 Features

- ✅ Generate unique GUIDs for each user or session  
- 📱 Create dynamic QR codes directly in the browser  
- 🔗 Verify QR codes via `verify.php` with GUID validation  
- 🔒 Secure password change page with form validation  
- 🌐 Automatic base URL detection (`get_base_url()` helper)  
- 🧱 Clean, modular PHP structure ready for extension  

---

📜 License

This project is licensed under the MIT License — free for personal and commercial use.

👨‍💼 Author

OP Virtual Technology System Ltd.
💻 Building practical solutions with PHP, JS, and security best practices.
📧 paultnd@gmail.com


🛡️ Security Notes

Always sanitize inputs (filter_input, htmlspecialchars, etc.)
Use prepared statements for all database queries
Never expose raw GUIDs or user tokens publicly without verification
Enforce HTTPS on all production environments
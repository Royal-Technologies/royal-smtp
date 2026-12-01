# Royal SMTP

<p align="center">
  <img src="assets/images/royal-smtp-772x250.png" alt="Royal SMTP Banner" width="772">
</p>

<p align="center">
  <a href="https://github.com/Royal-Technologies/royal-smtp"><img src="https://img.shields.io/badge/version-26.12.01.1-blue.svg" alt="Version"></a>
  <img src="https://img.shields.io/badge/Price-100%25%20Free%20Forever-brightgreen.svg" alt="100% Free">
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-GPL--2.0%2B-green.svg" alt="License"></a>
  <img src="https://img.shields.io/badge/WordPress-5.8%2B-blue.svg" alt="WordPress">
  <img src="https://img.shields.io/badge/PHP-7.4%2B-purple.svg" alt="PHP">
  <img src="https://img.shields.io/badge/Auto--Updates-Supported-success.svg" alt="Auto-Updates">
</p>

---

## 🌟 100% Free & Open Source — No Pro Version, No Limits!

> **🎉 Royal SMTP is completely FREE forever!**  
> Unlike other SMTP plugins, **there is NO paid "Pro" upgrade, NO paywalls, and NO feature restrictions.**  
> Every feature — from **Email Logging**, **Email Queueing**, **SweetAlert2 Notifications**, to **Automated WordPress Updates** — is 100% free and included out-of-the-box.

---

## 📧 Description

**Royal SMTP** solves WordPress email deliverability problems once and for all. By routing emails through reliable SMTP servers and transactional mail providers, your emails land directly in the inbox instead of the spam/junk folder.

### Key Highlights:
- **100% Free Forever:** All features, all providers, zero restrictions.
- **Auto-Connect Presets:** One-click presets for Gmail, Zoho Mail, Zoho ZeptoMail, Outlook, SendGrid, Brevo, and more.
- **No Third-Party Plugins Required:** Direct SMTP connection for Gmail, Zoho, and ZeptoMail without complex Google Cloud Console or Zoho OAuth configurations.
- **Automated Updates:** Receive new features and bug fixes directly in your WordPress dashboard via GitHub Releases.
- **Detailed Email Logs:** Inspect recipient, subject, headers, delivery status, and resend failed emails.
- **Background Queue System:** Process batch emails smoothly using WP-Cron.
- **SweetAlert2 Alerts & Modern UI:** Beautiful, responsive admin interface.

---

## 🚀 Supported Providers

| Provider | Auto-Connect | Extra Plugin Needed? |
| :--- | :---: | :---: |
| **Gmail / Google Workspace** | ✅ 1-Click Preset | ❌ **No (App Password)** |
| **Zoho Mail** | ✅ 1-Click Preset | ❌ **No (App Password)** |
| **Zoho ZeptoMail** | ✅ 1-Click Preset | ❌ **No (Token Auth)** |
| **Outlook / Microsoft 365** | ✅ 1-Click Preset | ❌ **No** |
| **SendGrid** | ✅ 1-Click Preset | ❌ **No** |
| **Brevo (Sendinblue)** | ✅ 1-Click Preset | ❌ **No** |
| **Mailgun** | ✅ 1-Click Preset | ❌ **No** |
| **Amazon SES** | ✅ 1-Click Preset | ❌ **No** |
| **Postmark** | ✅ 1-Click Preset | ❌ **No** |
| **Custom SMTP Server** | ✅ Custom Config | ❌ **No** |

---

## 🔌 Direct Setup Without Other Plugins (কোনো অন্য প্লাগইন ছাড়া কানেক্ট)

### 1. Gmail / Google Workspace Setup
You **do not need** the Google Cloud Console API or external OAuth plugins!
1. Go to your **Google Account** &rarr; **Security**.
2. Turn on **2-Step Verification** (if not already enabled).
3. Visit [Google App Passwords](https://myaccount.google.com/apppasswords).
4. Create an App name (e.g. `WordPress SMTP`) and copy the 16-character password generated.
5. In **Royal SMTP**:
   - Click the **Gmail** provider card.
   - Enter your Gmail address as **Username** and **From Email**.
   - Paste the 16-character password into **Password**.
   - Save and send a Test Email!

### 2. Zoho Mail Setup
You **do not need** any Zoho developer app or OAuth plugin!
1. Log in to [Zoho Accounts Security](https://accounts.zoho.com/home#security/security_pwd).
2. Under **Application-Specific Passwords**, click **Generate New Password**.
3. In **Royal SMTP**:
   - Click the **Zoho Mail** provider card.
   - Enter your full Zoho email as **Username** and **From Email**.
   - Paste your Application-Specific Password into **Password**.
   - *(Optional for EU/India accounts: Use `smtp.zoho.eu` or `smtp.zoho.in`)*.
   - Save and send a Test Email!

### 3. Zoho ZeptoMail Setup (Transactional Email)
You **do not need** ZeptoMail plugins or SDKs!
1. Log in to your [ZeptoMail Console](https://zeptomail.zoho.com).
2. Go to **Mail Agents** &rarr; select your agent &rarr; **Setup Info** &rarr; **SMTP**.
3. Copy your **Send Mail Token**.
4. In **Royal SMTP**:
   - Click the **Zoho ZeptoMail** provider card.
   - The Username will automatically be set to `emailapikey`.
   - Paste your **Send Mail Token** into the **Password** field.
   - Set your verified sender address in **From Email**.
   - Save and send a Test Email!

---

## 📦 Installation

### From GitHub Release (Recommended)
1. Download `royal-smtp.zip` from [GitHub Releases](https://github.com/Royal-Technologies/royal-smtp/releases).
2. In WordPress Admin, go to **Plugins** &rarr; **Add New** &rarr; **Upload Plugin**.
3. Choose the downloaded zip file and click **Install Now**.
4. Activate the plugin and go to **Royal SMTP** in the admin sidebar.

### Git Clone
```bash
cd wp-content/plugins/
git clone https://github.com/Royal-Technologies/royal-smtp.git
```

---

## 🔄 Automatic Updates

Royal SMTP includes native update checking via GitHub. When a new version is released:
- A notification will appear in your WordPress **Plugins** screen.
- You can enable **Automatic Updates** for Royal SMTP so your site is always running the latest and most secure version.
- You can also view release notes directly inside the WordPress "View Details" popup.

---

## 🛠️ Features Breakdown

- **One-Click Connection Test:** Check socket connectivity to the SMTP host before sending test emails.
- **Instant Test Email:** Send an HTML test email with live SweetAlert2 status alerts.
- **Detailed Email Logs:** Search, filter, view full headers and body, and re-send failed emails with 1 click.
- **Email Queue:** Prevent server timeouts when sending mass emails (WooCommerce orders, newsletters, notifications).
- **Import / Export:** Easily migrate or backup your SMTP configurations.
- **Multilingual Ready:** Full Bengali (`bn_BD`) translation included.

---

## 🏢 Developer & Contact

<div align="center">

<h3>Royal Technologies</h3>
<p><em>Professional Web Development, WordPress Plugins &amp; Software Solutions</em></p>

<table>
  <tr>
    <th align="left">📍 Address</th>
    <td align="left">D - 408, Housing Estate, Kushtia -7000</td>
  </tr>
  <tr>
    <th align="left">📧 Email</th>
    <td align="left"><a href="mailto:info@royaltechbd.com">info@royaltechbd.com</a></td>
  </tr>
  <tr>
    <th align="left">🌐 Website</th>
    <td align="left"><a href="https://www.royaltechbd.com">https://www.royaltechbd.com</a></td>
  </tr>
  <tr>
    <th align="left">📱 Phone</th>
    <td align="left"><a href="tel:01552333272">01552333272</a></td>
  </tr>
</table>

<br>

<a href="https://www.royaltechbd.com"><img src="https://img.shields.io/badge/Website-royaltechbd.com-1d4ed8?style=for-the-badge&logo=google-chrome&logoColor=white" alt="Website"></a>
<a href="mailto:info@royaltechbd.com"><img src="https://img.shields.io/badge/Email-info%40royaltechbd.com-059669?style=for-the-badge&logo=gmail&logoColor=white" alt="Email"></a>
<a href="tel:01552333272"><img src="https://img.shields.io/badge/Phone-01552333272-d97706?style=for-the-badge" alt="Phone"></a>

</div>

---

## 📄 License & Credits

- **License:** GPL-2.0+ (100% Free & Open Source)
- **Developer:** [Royal Technologies](https://www.royaltechbd.com)
- **Repository:** [https://github.com/Royal-Technologies/royal-smtp](https://github.com/Royal-Technologies/royal-smtp)

<p align="center"><strong>Made with ❤️ by <a href="https://www.royaltechbd.com">Royal Technologies</a></strong></p>

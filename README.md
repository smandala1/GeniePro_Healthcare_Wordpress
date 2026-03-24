# GeniePro Healthcare — WordPress Theme

A complete custom WordPress theme replicating the GeniePro Healthcare React app.

---

## Deployment Steps

### 1. Install the Theme

1. Zip the `geniepro-healthcare/` folder
2. WordPress Admin → **Appearance → Themes → Add New → Upload Theme**
3. Upload `geniepro-healthcare.zip`
4. Click **Activate**

> **On activation**, 6 sample jobs are automatically created and the referrals database table is created.

---

### 2. Configure Homepage

1. WordPress Admin → **Settings → Reading**
2. Set *Your homepage displays* to **"A static page"**
3. Create a new page titled **"Home"** (leave content blank)
4. Set it as the **Homepage**

---

### 3. Create Pages & Assign Templates

Create the following pages in **Pages → Add New** and assign the correct template via **Page Attributes → Template**:

| Page Title          | Slug                      | Template                  |
|---------------------|---------------------------|---------------------------|
| Find Jobs           | `careers`                 | Find Jobs                 |
| About Us            | `about`                   | About Us                  |
| Contact Us          | `contact`                 | Contact Us                |
| Refer a Friend      | `refer`                   | Refer a Friend            |
| Privacy Policy      | `privacy-policy`          | Privacy Policy            |
| Terms & Conditions  | `terms-and-conditions`    | Terms and Conditions      |

---

### 4. Set Up Navigation Menus

1. **Appearance → Menus → Create New Menu** named `Primary Menu`
2. Add pages: Home, Find Jobs, About, Contact
3. Assign to location: **Primary Navigation**
4. Create a second menu named `Footer Menu` for the footer links

---

### 5. Upload Logo

1. **Appearance → Customize → Site Identity**
2. Upload your logo image (recommended: 200×50px PNG with transparency)
3. The logo appears in the header and footer

---

### 6. Upload Specialty Images

Go to **Media → Add New** and upload images named:

| Image              | Used For           | Recommended Size |
|--------------------|--------------------|------------------|
| `nursing.jpg`      | Nursing specialty  | 600×800px        |
| `allied-health.jpg`| Allied Health      | 600×800px        |
| `nonclinical.jpg`  | Nonclinical        | 600×800px        |
| `pharma.jpg`       | Pharma             | 600×800px        |

Then set the images via **Appearance → Customize → Specialty Images** (or use the admin Options page if added).

---

### 7. Contact Form (Optional — WPForms)

The contact page has a fallback HTML form built-in. Optionally:

1. Install **WPForms Lite** plugin
2. Create a contact form
3. Note the form ID
4. **Appearance → Customize → GeniePro Contact Info** → set the form ID

---

### 8. Configure Contact Info

**Appearance → Customize → GeniePro Contact Info**:
- Email: `hiring@genieprohealthcare.com`
- Phone: `(470) 297-2727`
- Location: `Alpharetta, GA`

---

### 9. Manage Jobs

Go to **Jobs → Add New** to create additional job listings.

**Fields available:**
- Job Title (post title)
- Description (post content)
- Company, City, State
- Job Type: full-time / part-time / contract / travel / per-diem
- Specialty: nursing / allied-health / nonclinical / pharma
- Salary Min/Max (in $k, e.g. 85 = $85k)
- Featured: Yes/No

---

### 10. Manage Applications

View all submitted applications at **Applications** in the admin menu.

Each application shows:
- Applicant name, email, phone
- Specialty, years of experience
- Resume download link
- Status: Pending / Reviewed / Accepted / Rejected

Admin receives an email notification for each new application.

---

### 11. Moderate Reviews

Testimonials are stored as WordPress comments with type `geniepro_review`.

1. **Comments** in admin → filter/approve reviews
2. Approved reviews appear in the homepage slider

---

## REST API Endpoints

All endpoints are under `/wp-json/geniepro/v1/`:

| Method | Endpoint         | Description                      |
|--------|------------------|----------------------------------|
| GET    | `/jobs`          | List jobs (with filters)         |
| GET    | `/jobs/{id}`     | Single job                       |
| POST   | `/apply`         | Submit application + create user |
| POST   | `/reviews`       | Submit a review (pending)        |
| GET    | `/reviews`       | Get approved reviews             |
| POST   | `/refer`         | Send a referral invite           |

### GET /jobs Parameters

| Param      | Type   | Description                          |
|------------|--------|--------------------------------------|
| specialty  | string | nursing, allied-health, nonclinical, pharma |
| type       | string | full-time, part-time, contract, travel, per-diem |
| search     | string | Keyword search                       |
| location   | string | City or state                        |
| min_salary | int    | Minimum salary in $k (e.g. 70)       |
| limit      | int    | Results per page (default: 6, max: 50) |
| offset     | int    | Pagination offset                    |
| featured   | string | `1` to show featured only            |

---

## Theme Stats (Used Site-Wide)

These exact numbers are used throughout the theme:

| Metric                    | Value       |
|---------------------------|-------------|
| Open Roles                | 50+         |
| Placements                | 200+        |
| Avg. Fill Time            | 48h         |
| Healthcare Professionals  | 500+        |
| Partner Facilities        | 11+         |
| Specialties Covered       | 4           |
| Satisfaction Rate         | 95%         |
| Talent Team               | 20+         |
| Active Candidates         | 50+         |

---

## File Structure

```
geniepro-healthcare/
├── style.css                   ← Theme header
├── functions.php               ← Setup, enqueues, customizer
├── header.php                  ← Sticky navbar + modals
├── footer.php                  ← Footer + apply modal
├── index.php                   ← Home page (9 sections)
├── single-job.php              ← Individual job page
├── page-careers.php            ← Jobs listing + filters
├── page-about.php              ← About us
├── page-contact.php            ← Contact
├── page-refer.php              ← Refer a friend
├── page-privacy-policy.php     ← Privacy policy
├── page-terms-and-conditions.php
├── assets/
│   ├── css/main.css            ← All styles (pure CSS)
│   ├── js/main.js              ← All JS (vanilla, no jQuery)
│   └── images/                 ← Theme images
└── inc/
    ├── cpt-jobs.php            ← Jobs CPT + meta boxes + seeder
    ├── applications.php        ← Applications CPT
    └── jobs-api.php            ← REST API endpoints
```

---

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Pretty Permalinks enabled (Settings → Permalinks → Post name)

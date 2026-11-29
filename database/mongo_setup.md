# MongoDB setup — `job_postings` collection

Database name: `jobconnect`
Collection name: `job_postings`

Why MongoDB here: every posting type needs different fields. A software
internship needs `skills` and `rounds`. A research assistantship needs
`qualifications` and `stipend` but no rounds at all. Forcing every posting
into the same fixed MySQL columns would leave lots of unused/nullable
fields. A document per posting only stores what that posting actually needs.

## Document shape (fields vary by posting type — this is not a rigid schema)

```json
{
  "_id": "ObjectId(...)",
  "title": "Frontend Developer Intern",
  "company_name": "TechNova Pvt Ltd",
  "recruiter_id": 1,
  "type": "internship",
  "description": "Work on the React dashboard used by 10k+ users.",
  "skills": ["HTML", "CSS", "JavaScript", "React"],
  "eligible_branches": ["CSE", "IT"],
  "min_cgpa": 7.0,
  "stipend": "₹15,000/month",
  "duration": "3 months",
  "rounds": ["Resume shortlist", "Technical interview"],
  "deadline": "2026-10-15",
  "posted_at": "2026-09-04T10:00:00Z",
  "status": "open"
}
```

A research-assistant posting might instead look like:

```json
{
  "_id": "ObjectId(...)",
  "title": "Research Assistant - NLP Lab",
  "company_name": "Dept. of Computer Science",
  "recruiter_id": 4,
  "type": "research",
  "description": "Assist with data annotation and experiments.",
  "qualifications": ["Familiarity with Python", "Coursework in ML"],
  "stipend": "₹8,000/month",
  "deadline": "2026-09-30",
  "posted_at": "2026-09-01T09:00:00Z",
  "status": "open"
}
```

Both live in the same collection with no schema conflict — this is the
concrete thing to point at when you explain "why MongoDB" in your viva.

## One-time setup (using the `mongosh` shell)

```js
use jobconnect
db.createCollection("job_postings")

// helpful indexes for filtering/searching
db.job_postings.createIndex({ status: 1 })
db.job_postings.createIndex({ skills: 1 })
db.job_postings.createIndex({ eligible_branches: 1 })

// optional: insert one sample posting to test with
db.job_postings.insertOne({
  title: "Frontend Developer Intern",
  company_name: "TechNova Pvt Ltd",
  recruiter_id: 1,
  type: "internship",
  description: "Work on the React dashboard used by 10k+ users.",
  skills: ["HTML", "CSS", "JavaScript", "React"],
  eligible_branches: ["CSE", "IT"],
  min_cgpa: 7.0,
  stipend: "₹15,000/month",
  duration: "3 months",
  rounds: ["Resume shortlist", "Technical interview"],
  deadline: "2026-10-15",
  posted_at: new Date(),
  status: "open"
})
```

## PHP driver requirement

Your PHP install needs the MongoDB extension + library:

```bash
pecl install mongodb          # enables the ext-mongodb PHP extension
composer require mongodb/mongodb   # the PHP library that api/*.php files use
```

Then add `extension=mongodb.so` to your `php.ini` and restart Apache
(in XAMPP: restart Apache from the control panel after editing php.ini).

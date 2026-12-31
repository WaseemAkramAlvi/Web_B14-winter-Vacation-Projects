# Student submission guide

## Before submitting

Read your assigned Word document in the projects/ folder. Complete your application and documentation on your own machine. Ensure source code, SQL schema with fictional sample entries and documentation are included. Large videos should be shared using a safe link rather than uploading the MP4 here.

## Submit using the GitHub website

1. Sign in to GitHub and open the instructor's repository.
2. Select **Fork** and create a fork under your own account. Do not request write access to the instructor's repository.
3. In your fork, create a branch (for example, student-01-submission).
4. Find your numbered project folder and open its submission/ subfolder.
5. Upload documents to documents/, PHP application files to source-code/ and SQL schema/fictional seed data to database/. Update submission/README.md. Commit all changes to your branch. If browser upload does not preserve folder structure, use Git (below).
6. Open a pull request comparing your fork's submission branch to the instructor's repository's main branch.
7. Use a clear title like **Project 01 — School Management System — Submission**.
8. Check the PR file list: every changed file must be in your own submission/ folder. Do not share real student identities, real records or credentials.
9. Submit the pull request; respond to instructor feedback by updating the same branch.

## Submit using Git (recommended for code folders)

After forking, clone your fork and create your branch. Replace the placeholders with the actual GitHub username and your assigned folder.

    git clone https://github.com/YOUR-USERNAME/GTTI-Summer-Vacation-Projects.git
    cd GTTI-Summer-Vacation-Projects
    git switch -c student-01-submission
    # Add your own files in projects/01-school-management-system/submission/
    git add projects/01-school-management-system/submission/
    git diff --cached --stat
    git commit -m "Submit project 01"
    git push -u origin student-01-submission

Open a pull request on GitHub from your fork/branch to the instructor's repository and its main branch. Use your actual assigned project path, not project 01 unless it is yours.

## Recommended documentation files

    submission/
      README.md
      documents/
        SRS.pdf
        ERD.pdf
        Wireframes.pdf
        User_Manual.pdf
        Screenshots.pdf
        Presentation.pptx
      source-code/
        index.php
        assets/
      database/
        schema.sql
        sample_data.sql

The file names are suggestions. Include the required deliverables from your assignment, and use your own application structure.

## Final check

- Application runs locally on XAMPP or equivalent.
- SQL schema imports successfully and uses fictional data.
- All required project documentation is included.
- Only your submission folder appears in the pull request.
- No private information, real credentials or real databases are present.

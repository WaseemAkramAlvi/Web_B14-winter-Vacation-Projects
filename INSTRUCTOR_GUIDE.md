# Instructor review guide

## Set up the central public repository

Create **GTTI-Summer-Vacation-Projects** as a public repository owned by your own GitHub account. Push or upload the starter folder contents (not the ZIP itself). Use main as the default branch. Students do not need collaborator access: they can fork the public repository and send pull requests.

If available in your GitHub plan/settings, configure a branch protection rule or ruleset for main requiring a pull request, and restrict direct changes appropriately. Do not share admin access. Even without protection, students with forks cannot directly push to your repository.

Assign each slot 01–22 to one student privately. Keep names, roll numbers, marks and confidential feedback outside this public repository.

## Review and evaluate

1. Locate the pull request for a project slot.
2. In **Files changed**, confirm the student modified only projects/<assigned-folder>/submission/. Reject changes to assignment or another student's folder.
3. Review documentation, code and SQL schema without executing untrusted code in a privileged environment. Run student applications only in an isolated local test environment with synthetic data.
4. Request changes if missing or incorrect. The student should update the same PR.
5. Merge only after reviewing the submission, and verify the student's files are present in the correct folder on main.
6. Record attendance, the 100-mark rubric and viva results privately, not in public GitHub comments or files.

If students need to keep their code private or avoid viewing classmates' work in the future, consider individual private repositories instead of a single public repo.

## Initial push from a local computer

Create an empty public GitHub repository with the above name (do not initialize it with a README), then extract this starter folder. In Git Bash or a terminal open the folder containing this README and run:

    git init -b main
    git add .
    git commit -m "Initialize 22 GTTI student project assignments"
    git remote add origin https://github.com/YOUR-USERNAME/GTTI-Summer-Vacation-Projects.git
    git push -u origin main

Replace YOUR-USERNAME with your account name. GitHub will require sign-in or authentication when pushing. If you use GitHub's website instead, use **Add file → Upload files** and upload the extracted repository contents, preserving folders (not the ZIP).

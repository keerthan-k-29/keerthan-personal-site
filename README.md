# Keerthan K. — Personal Website

A responsive multi-page personal website created for Web Technology Programming Assignment 1 using HTML5, CSS3, JavaScript and jQuery.

## Pages

- `index.html` — portfolio landing page
- `resume.html` — resume based on the supplied DOCX
- `biodata.html` — separate personal bio-data page

## Run locally

Open `index.html` in a browser, or run a local static server from this folder (for example, `python -m http.server 8000`) and visit `http://localhost:8000`.

The navigation, responsive mobile menu, smooth in-page links and scroll reveal effects are implemented in `script.js`. jQuery and the fonts are loaded from CDNs, so those enhancements and fonts need an internet connection; the pages remain readable without them.

## Publish with GitHub Pages

1. Sign in to GitHub and create a **public** repository. For the root URL `https://YOUR-USERNAME.github.io/`, name it `YOUR-USERNAME.github.io`; otherwise use any name, such as `personal-website`.
2. In this folder, initialize/commit the site and push it to the repository's `main` branch. Example commands:

   ```sh
   git init
   git add index.html resume.html biodata.html styles.css script.js README.md keerthank_resume.docx
   git commit -m "Build personal portfolio website"
   git branch -M main
   git remote add origin https://github.com/YOUR-USERNAME/YOUR-REPOSITORY.git
   git push -u origin main
   ```

   If Git is already initialized, keep the existing repository and add the GitHub remote instead of running `git init` again. The included DOCX download only works when `keerthank_resume.docx` is copied into this folder and committed; otherwise remove the download button or change its target.
3. On GitHub, open the repository's **Settings → Pages**. Under **Build and deployment**, choose **Deploy from a branch**, select `main` and `/(root)`, then click **Save**.
4. Wait for the Pages deployment to finish (the Pages screen and the repository's **Actions** tab show its status). Open the URL shown there:
   - User/organization site: `https://YOUR-USERNAME.github.io/`
   - Project site: `https://YOUR-USERNAME.github.io/YOUR-REPOSITORY/`
5. Replace `YOUR-USERNAME` and, for a project site, `YOUR-REPOSITORY` with the actual GitHub account and repository names. A live public URL cannot be generated until the site is pushed to a GitHub account with Pages enabled.

## Personal details

The Resume page uses the supplied resume's details. Bio-data includes only information present in that resume; add any additional personal fields only if desired/required.

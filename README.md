# FitCheck build check demo

A stock Mage-OS 4.2.0 store (Magento 2.4.9), set up with `fitcheck init --build`.

Every pull request runs two checks on GitHub's own runners:

- **FitCheck**: the static compatibility check (Safe, Review or Blocked).
- **Magento build**: installs the store on an empty database, switches to production mode, runs `setup:di:compile` and `setup:static-content:deploy`, then loads the home page, customer login, admin login and a deployed stylesheet.

The build steps are in `ci/fitcheck-build.sh`; the workflow is `.github/workflows/magento-build.yml`. Mage-OS needs no repo.magento.com keys, so there are no secrets in this repo.

Docs: https://github.com/magekwik/fitcheck/blob/main/docs/build.md

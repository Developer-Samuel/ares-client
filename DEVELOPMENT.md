# 🛠 Development Guide

This document outlines the local development workflow and CI/CD simulation for **ares-client**. To maintain high architectural standards, we use localized runner simulations to ensure environment parity.

---

## 🏗 Local CI/CD Simulation

We use [nektos/act](https://github.com/nektos/act) to run GitHub Actions locally. This allows us to validate logic across multiple PHP versions (Matrix Strategy) without polluting the global git history.

### 1. Prerequisites (WSL2 / Linux)

> **Docker Engine** must be installed and running. If you are on Windows, ensure **Docker Desktop** is installed and [WSL2 integration](https://docs.docker.com/desktop/wsl/) is enabled for your distribution.

If you are developing on Windows via **WSL2**, install `act` directly into your Linux distribution:

```bash
# Download and install act
curl -s https://raw.githubusercontent.com/nektos/act/master/install.sh | sudo bash

# Move binary to global path
sudo mv bin/act /usr/local/bin/act

# Verify installation
act --version
```

> When running `act` for the first time, you will be prompted to choose a Docker image. Select **Medium**. It provides the optimal balance between speed and tool availability (required for PHP environment bootstrapping).

### 2. Configuration via `.actrc`

The project includes a `.actrc` file in the root directory. This ensures every contributor runs the same checks with the same parameters — no manual flags required.

```text
--container-architecture linux/amd64
--no-cache-server
--pull=false
```

---

## 📜 Available CI Commands

| Command          | Description                                      |
|------------------|--------------------------------------------------|
| `act`            | Simulates a full GitHub push event (all jobs)    |
| `act -j ares`    | Targets only the ARES CLI job                    |
| `act -j quality` | Targets only the code quality job                |
| `act -j testing` | Targets only the testing job (PHPStan + PHPUnit) |

---

## ⚓ Environment Parity

We explicitly use `--container-architecture linux/amd64` to ensure the local environment strictly mirrors the official GitHub-hosted runners, regardless of the host machine architecture.

---

## 🔁 CI/CD Pipelines

| Pipeline         | File                            | Description                             |
|------------------|---------------------------------|-----------------------------------------|
| 🔍 ARES CI       | `.github/workflows/ares.yml`    | ARES CLI command validation            |
| ✅ Quality       | `.github/workflows/quality.yml` | Rector + PHP CS Fixer (dry-run)        |
| 🧪 Testing       | `.github/workflows/testing.yml` | PHPStan + PHPUnit across PHP 8.2-8.5   |
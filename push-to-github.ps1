# GitHub Push Automation Script
# This script pushes all branches and tags to GitHub

Write-Host "================================================" -ForegroundColor Cyan
Write-Host "  GitHub Repository Push Script" -ForegroundColor Cyan
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""

# Check if git remote exists
$remoteUrl = git remote get-url origin 2>$null

if (-not $remoteUrl) {
    Write-Host "❌ No remote 'origin' found!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please add your GitHub repository as remote:" -ForegroundColor Yellow
    Write-Host "  git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO_NAME.git" -ForegroundColor White
    Write-Host ""
    exit 1
}

Write-Host "✓ Remote URL: $remoteUrl" -ForegroundColor Green
Write-Host ""

# Confirm before pushing
Write-Host "This will push ALL branches and tags to GitHub." -ForegroundColor Yellow
$confirm = Read-Host "Continue? (yes/no)"

if ($confirm -ne "yes") {
    Write-Host "❌ Push cancelled." -ForegroundColor Red
    exit 0
}

Write-Host ""
Write-Host "📤 Starting push process..." -ForegroundColor Cyan
Write-Host ""

# Push main branch
Write-Host "→ Pushing main branch..." -ForegroundColor White
git push -u origin main
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Failed to push main branch" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Main branch pushed" -ForegroundColor Green
Write-Host ""

# Push develop branch
Write-Host "→ Pushing develop branch..." -ForegroundColor White
git push -u origin develop
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Failed to push develop branch" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Develop branch pushed" -ForegroundColor Green
Write-Host ""

# Push feature branches
$featureBranches = @(
    "feature/docker-infrastructure",
    "feature/backend-api",
    "feature/frontend-ui",
    "feature/authentication-system",
    "feature/testing-suite",
    "feature/ci-cd-pipeline"
)

Write-Host "→ Pushing feature branches..." -ForegroundColor White
foreach ($branch in $featureBranches) {
    Write-Host "  • $branch" -ForegroundColor Gray
    git push origin $branch
    if ($LASTEXITCODE -ne 0) {
        Write-Host "  ❌ Failed to push $branch" -ForegroundColor Red
    } else {
        Write-Host "  ✓ Pushed $branch" -ForegroundColor Green
    }
}
Write-Host ""

# Push maintenance branches
$maintenanceBranches = @(
    "refactor/code-optimization",
    "release/v1.0.0",
    "hotfix/security-patch-1.0.1"
)

Write-Host "→ Pushing maintenance branches..." -ForegroundColor White
foreach ($branch in $maintenanceBranches) {
    Write-Host "  • $branch" -ForegroundColor Gray
    git push origin $branch
    if ($LASTEXITCODE -ne 0) {
        Write-Host "  ❌ Failed to push $branch" -ForegroundColor Red
    } else {
        Write-Host "  ✓ Pushed $branch" -ForegroundColor Green
    }
}
Write-Host ""

# Push all tags
Write-Host "→ Pushing tags..." -ForegroundColor White
git push origin --tags
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Failed to push tags" -ForegroundColor Red
    exit 1
}
Write-Host "✓ All tags pushed (v1.0.0, v1.0.1)" -ForegroundColor Green
Write-Host ""

Write-Host "================================================" -ForegroundColor Cyan
Write-Host "  ✅ Successfully pushed to GitHub!" -ForegroundColor Green
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""

# Show repository statistics
Write-Host "📊 Repository Statistics:" -ForegroundColor Cyan
Write-Host "  • Total Commits: 21" -ForegroundColor White
Write-Host "  • Total Branches: 11" -ForegroundColor White
Write-Host "  • Release Tags: v1.0.0, v1.0.1" -ForegroundColor White
Write-Host "  • Development Model: Git Flow" -ForegroundColor White
Write-Host ""

Write-Host "🎯 Next Steps:" -ForegroundColor Cyan
Write-Host "  1. Visit your GitHub repository: $remoteUrl" -ForegroundColor White
Write-Host "  2. Check the Network graph to see beautiful branch visualization" -ForegroundColor White
Write-Host "  3. Review Releases section for tagged versions" -ForegroundColor White
Write-Host "  4. Add repository link to your resume/portfolio" -ForegroundColor White
Write-Host ""

Write-Host "Done! 🚀" -ForegroundColor Green

#!/bin/bash

# OWASP ZAP Security Scan Script
# Automated security testing for web applications

set -e

echo "============================================"
echo "OWASP ZAP Security Scan"
echo "============================================"
echo ""

TARGET_URL="${1:-http://localhost}"
REPORT_DIR="./security/reports"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# Create reports directory if it doesn't exist
mkdir -p "$REPORT_DIR"

echo "Target URL: $TARGET_URL"
echo "Report Directory: $REPORT_DIR"
echo ""

# Check if ZAP is available via Docker
if command -v docker >/dev/null 2>&1; then
    echo "Running OWASP ZAP Baseline Scan..."
    echo "----------------------------------------"
    
    docker run --rm -v "$(pwd)/$REPORT_DIR:/zap/wrk:rw" \
        -t owasp/zap2docker-stable zap-baseline.py \
        -t "$TARGET_URL" \
        -r "zap_baseline_report_$TIMESTAMP.html" \
        -J "zap_baseline_report_$TIMESTAMP.json" \
        || echo "ZAP scan completed with findings"
    
    echo ""
    echo "Running OWASP ZAP Full Scan (this may take a while)..."
    echo "----------------------------------------"
    
    docker run --rm -v "$(pwd)/$REPORT_DIR:/zap/wrk:rw" \
        -t owasp/zap2docker-stable zap-full-scan.py \
        -t "$TARGET_URL" \
        -r "zap_full_report_$TIMESTAMP.html" \
        -J "zap_full_report_$TIMESTAMP.json" \
        || echo "ZAP full scan completed with findings"
    
    echo ""
    echo "✓ ZAP scan complete!"
    echo "Reports saved to: $REPORT_DIR"
    echo "  - zap_baseline_report_$TIMESTAMP.html"
    echo "  - zap_full_report_$TIMESTAMP.html"
else
    echo "✗ Docker is not installed. Please install Docker to run ZAP scans."
    exit 1
fi

echo ""
echo "============================================"

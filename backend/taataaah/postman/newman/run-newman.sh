#!/bin/bash
# ============================================================
#  Taataaah API - Newman Workflow Test Runner
#  Usage: ./run-newman.sh
#
#  Prerequisites:
#    npm install -g newman
#
#  This runs the full workflow test suite against your local API.
#  Make sure the Laravel server is running first:
#    php artisan serve
# ============================================================

echo ""
echo "========================================"
echo " Taataaah API - Newman Workflow Tests"
echo "========================================"
echo ""

if ! command -v newman &> /dev/null; then
    echo "[ERROR] Newman is not installed."
    echo "Install it with: npm install -g newman"
    exit 1
fi

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

echo "Running workflow tests..."
echo ""

newman run "$SCRIPT_DIR/taataaah-workflow.postman_collection.json" \
    -e "$SCRIPT_DIR/local.postman_environment.json" \
    --color on

echo ""
echo "========================================"
echo " Tests Complete"
echo "========================================"

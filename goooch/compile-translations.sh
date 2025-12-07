#!/bin/bash
# Goooch Theme Translation Compiler
# Compiles .po files to .mo files for use in WordPress

SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
LANGUAGES_DIR="$SCRIPT_DIR/languages"

echo "Compiling Goooch Theme Translations..."
echo "========================================"

# Check if msgfmt is available
if ! command -v msgfmt &> /dev/null; then
    echo "Error: msgfmt not found. Please install gettext:"
    echo "  Ubuntu/Debian: sudo apt-get install gettext"
    echo "  macOS: brew install gettext"
    echo "  Windows: Use Poedit or similar tool"
    exit 1
fi

# Compile Chinese Simplified
if [ -f "$LANGUAGES_DIR/zh_CN.po" ]; then
    echo "Compiling zh_CN..."
    msgfmt -o "$LANGUAGES_DIR/zh_CN.mo" "$LANGUAGES_DIR/zh_CN.po"
    echo "✓ zh_CN.mo created"
fi

# Compile English
if [ -f "$LANGUAGES_DIR/en_US.po" ]; then
    echo "Compiling en_US..."
    msgfmt -o "$LANGUAGES_DIR/en_US.mo" "$LANGUAGES_DIR/en_US.po"
    echo "✓ en_US.mo created"
fi

# Compile Japanese
if [ -f "$LANGUAGES_DIR/ja_JP.po" ]; then
    echo "Compiling ja_JP..."
    msgfmt -o "$LANGUAGES_DIR/ja_JP.mo" "$LANGUAGES_DIR/ja_JP.po"
    echo "✓ ja_JP.mo created"
fi

echo "========================================"
echo "Translation compilation complete!"
echo ""
echo "Translation files are ready in: $LANGUAGES_DIR"

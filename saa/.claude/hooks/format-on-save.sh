#!/usr/bin/env bash
# .claude/hooks/format-on-save.sh
# Fires after every file edit Claude makes
 
FILE=$(jq -r .tool_input.file_path)
 
# Only format if file actually exists
if [ ! -f "$FILE" ]; then
  exit 0
fi
 
case "$FILE" in
  *.ts|*.tsx)
    npx prettier --write "$FILE"
    npx eslint --fix "$FILE"
    ;;
  *.py)
    ruff format "$FILE"
    ruff check --fix "$FILE"
    ;;
  *.go)
    gofmt -w "$FILE"
    ;;
  *.rs)
    rustfmt "$FILE"
    ;;
  *.css|*.scss)
    npx prettier --write "$FILE"
    ;;
esac
 
exit 0
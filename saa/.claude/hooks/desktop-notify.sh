#!/usr/bin/env bash
# .claude/hooks/desktop-notify.sh
# Fires when Claude finishes a task
 
# macOS
if command -v osascript &> /dev/null; then
  osascript -e 'display notification "Claude finished your task" with title "Claude Code"'
fi
 
# Linux
if command -v notify-send &> /dev/null; then
  notify-send "Claude Code" "Task complete"
fi
 
exit 0
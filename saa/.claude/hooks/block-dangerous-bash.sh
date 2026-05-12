#!/usr/bin/env bash

# .claude/hooks/block-dangerous.sh

# Fires BEFORE Claude runs any bash command
 
COMMAND=$(jq -r .tool_input.command)
 
# List of patterns that should NEVER run

DANGEROUS_PATTERNS=(

  "rm -rf"

  "git push --force"

  "git reset --hard"

  "DROP TABLE"

  "DELETE FROM"

  "chmod 777"

  "sudo rm"

  "> /dev/null 2>&1 &"  # background processes

)
 
for pattern in "${DANGEROUS_PATTERNS[@]}"; do

  if echo "$COMMAND" | grep -qi "$pattern"; then

    echo "BLOCKED: Dangerous command detected: $pattern"

    echo "Command was: $COMMAND"

    exit 1  # exit 1 = block the command

  fi

done
 
exit 0  # exit 0 = allow the command
 
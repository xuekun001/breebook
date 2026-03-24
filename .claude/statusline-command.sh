#!/usr/bin/env bash
# Claude Code status line script

input=$(cat)

cwd=$(echo "$input" | jq -r '.workspace.current_dir // .cwd // ""')
model=$(echo "$input" | jq -r '.model.display_name // ""')
used_pct=$(echo "$input" | jq -r '.context_window.used_percentage // empty')

# Shorten cwd: replace $HOME with ~
home_dir="$HOME"
short_cwd="${cwd/#$home_dir/~}"

# Get git branch (skip optional locks to avoid contention)
git_branch=""
if [ -n "$cwd" ] && [ -d "$cwd/.git" ] || git -C "$cwd" rev-parse --git-dir > /dev/null 2>&1; then
    git_branch=$(git -C "$cwd" symbolic-ref --short HEAD 2>/dev/null || git -C "$cwd" rev-parse --short HEAD 2>/dev/null)
fi

# Build status parts
parts=""

# Directory part
if [ -n "$short_cwd" ]; then
    parts="${short_cwd}"
fi

# Git branch part
if [ -n "$git_branch" ]; then
    parts="${parts} (${git_branch})"
fi

# Model part
if [ -n "$model" ]; then
    parts="${parts} | ${model}"
fi

# Context usage part
if [ -n "$used_pct" ]; then
    printf_pct=$(printf "%.0f" "$used_pct")
    parts="${parts} | ctx:${printf_pct}%"
fi

printf "%s" "$parts"

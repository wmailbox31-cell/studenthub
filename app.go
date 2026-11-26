package main

import (
	"fmt"
	"strings"
	"unicode"
)

// text helpers shared by the reporting commands

func normalize(s string) string {
	return strings.ToLower(strings.TrimSpace(s))
}

func initials(name string) string {
	parts := strings.Fields(name)
	var b strings.Builder
	for _, part := 
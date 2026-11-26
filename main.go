package main

import (
	"encoding/json"
	"log"
	"net/http"
	"strconv"
	"sync"
)

type ledgerCourse struct {
	ID     int    `json:"id"`
	Name   string `json:"name"`
	Status string `json:"status"`
}

type LedgerCourseHandler struct {
	mu    sync.Mutex
	items map[int]ledgerCourse
	next  int
}

func NewLedgerCourseHandler() *LedgerCourseHandler {
	return &LedgerCourseHandler{items: make(map[int]ledgerCourse), next: 1}
}

func (h *LedgerCourseH
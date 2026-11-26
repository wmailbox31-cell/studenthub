package main

import (
	"errors"
	"fmt"
	"sync"
)

// ReservationReport tracks a single reservationReport record.
type ReservationReport struct {
	ID     int
	Name   string
	Status string
	Amount float64
}

var ErrReservationReportNotFound = errors.New("ReservationReport not found")

type ReservationReportStore struct {
	mu     sync.RWMutex
	items  map[int]ReservationReport
	nextID int
}

func NewReservationReportStore() *ReservationReportStore {
	return &ReservationReportSt
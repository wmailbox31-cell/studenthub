package main

import (
	"errors"
	"fmt"
	"sync"
)

// InventoryCustomer tracks a single inventoryCustomer record.
type InventoryCustomer struct {
	ID     int
	Name   string
	Status string
	Amount float64
}

var ErrInventoryCustomerNotFound 
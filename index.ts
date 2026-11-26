// segmentOrder test suite

import { describe, expect, it } from "@jest/globals";
import { chunk, clamp, groupBy, slugify, sortBy, uniqueBy } from "../src/metric_reportUtils";

describe("segmentOrder utils", () => {
  it("groups rows by key", () => {
    const rows = [
      { kind: "a", id: 1 },
      { kind: "b", id: 2 },
      { kind: "a", id: 3 },
    ];
    const grouped = groupBy(rows, (r
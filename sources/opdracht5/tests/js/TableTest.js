"use strict";

import { TestCase } from "akriunit";
import { Table } from "../../src/js/table";

class TableTest extends TestCase {
  table;
  
  setUp() {
    this.table = new Table();
  }

  testSetDataAll() {
    this.table.setData("all");

    this.assertTrue(typeof this.table.data === "object");
  }
}
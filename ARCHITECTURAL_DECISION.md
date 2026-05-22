# Part 2 — Written Architectural Decision

## What I Start With: Measurement

Before choosing a solution I run `EXPLAIN ANALYZE` on the slow active-orders query and profile the write path under load. The 5-second read almost certainly means a missing index — a fact worth confirming before adding infrastructure. Skipping this step and reaching for Redis because it is "faster" is a common mistake: it treats the symptom without diagnosing the cause, and adds operational cost that may be entirely unnecessary.

## Option A — Add a Proper Index

A partial index on `status`, covering only active values (`pending`, `assigned`, `in_progress`), turns a full scan of millions of rows into a small index scan over the live fraction of the table. Because the index ignores completed and cancelled rows it stays small, keeping write overhead low even under high insert volume.

**Trade-off:** Every insert and status update pays a small maintenance cost. This is almost always worth the read gain. **This is where I start.** If the query drops from 5 seconds to under 300 ms with no new infrastructure, the problem is solved at the lowest possible cost.

## Option B — Redis Caching Layer

Cache the active-orders query result with a short TTL (10–15 seconds) and invalidate on status change. The existing `OrderObserver` fires on every update, so wiring invalidation there is straightforward. Staleness of a few seconds is acceptable on a dispatch screen.

**Trade-off:** Redis adds a consistency surface. On a cold cache under heavy load, all requests hit the database simultaneously (thundering herd), which requires extra mitigation. Redis also adds deployment, monitoring, and a new failure point. It papers over the problem rather than fixing the underlying access pattern.

**I reach for this** after confirming that A alone is insufficient, or when Redis is already running in the stack.

## Option C — Separate Table for Active Orders Only

A small `active_orders` table with only non-terminal rows makes the dispatch-screen read trivially fast. Write and read paths can scale independently.

**Trade-off:** Two sources of truth. A missed sync — a bug, a failed transaction — diverges them silently. Every write must update both tables atomically. This is the highest operational complexity of the three options and requires reconciliation jobs to be operated safely.

**I reserve this** for a deliberate architectural decision after A and B have been exhausted, not as a first response to pressure.

## Summary

Measure first. Deploy a partial index. Add Redis caching if the index cannot meet the SLA. Keep the separate table as a future option. Each step adds complexity only when evidence demands it.

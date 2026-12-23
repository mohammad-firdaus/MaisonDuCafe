<?php
// CR-03: single source for the transaction queries used by
// transactions.php (listing, single lookup) and transactions-report.php.

/**
 * Fetch transactions, newest first, each with its rows from transaction_items
 * under the 'items' key. Runs at most two queries, whatever the row count.
 *
 * @param string      $filter        daily | weekly | monthly | anything else = no date filter
 * @param int|null    $userId        only this user's transactions; null = all users
 * @param string|null $transactionId only this public ID (TXN-...); null = any
 */
function fetchTransactions($conn, $filter = 'all', $userId = null, $transactionId = null)
{
    $where = [];

    if ($userId) {
        $where[] = "t.user_id = " . (int)$userId;
    }
    if ($transactionId !== null) {
        $where[] = "t.transaction_id = '" . mysqli_real_escape_string($conn, $transactionId) . "'";
    }

    switch ($filter) {
        case 'daily':
            $where[] = "DATE(t.created_at) = CURDATE()";
            break;
        case 'weekly':
            $where[] = "YEARWEEK(t.created_at, 1) = YEARWEEK(CURDATE(), 1)";
            break;
        case 'monthly':
            $where[] = "MONTH(t.created_at) = MONTH(CURDATE()) AND YEAR(t.created_at) = YEAR(CURDATE())";
            break;
    }

    $sql = "SELECT t.*, u.full_name, u.email
            FROM transactions t
            JOIN users u ON t.user_id = u.id"
        . ($where ? " WHERE " . implode(" AND ", $where) : "")
        . " ORDER BY t.created_at DESC";

    $transactions = [];
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $row['items'] = [];
        $transactions[$row['id']] = $row;
    }

    if (!$transactions) {
        return [];
    }

    // Items are loaded separately, not joined above: a join would repeat a
    // transaction once per item and inflate the report's count and revenue.
    $ids = implode(',', array_map('intval', array_keys($transactions)));
    $result = mysqli_query($conn, "SELECT * FROM transaction_items WHERE transaction_id IN ($ids)");
    while ($item = mysqli_fetch_assoc($result)) {
        $transactions[$item['transaction_id']]['items'][] = $item;
    }

    return array_values($transactions);
}

# ERD Sederhana

```mermaid
erDiagram
    users ||--o{ goods_receipts : inputs
    users ||--o{ distributions : inputs
    items ||--o{ stock_batches : has
    items ||--o{ goods_receipt_items : received
    items ||--o{ distribution_items : distributed
    stock_batches ||--o{ goods_receipt_items : formed_by
    stock_batches ||--o{ distribution_items : consumed_by
    goods_receipts ||--o{ goods_receipt_items : contains
    distributions ||--o{ distribution_items : contains

    users {
        bigint id
        string name
        string email
        string password
        enum role
    }

    items {
        bigint id
        string name
        string unit
        enum category
        decimal default_price
        boolean is_active
    }

    stock_batches {
        bigint id
        bigint item_id
        string unit
        decimal price
        integer quantity
        string batch_number
        date expiry_date
        enum category
        string source
    }

    goods_receipts {
        bigint id
        string receipt_number
        date receipt_date
        string source
        bigint created_by
        text notes
    }

    goods_receipt_items {
        bigint id
        bigint goods_receipt_id
        bigint item_id
        bigint stock_batch_id
        integer quantity
        string batch_number
        date expiry_date
    }

    distributions {
        bigint id
        string sbbk_number
        date distribution_date
        enum destination_type
        string destination_name
        bigint created_by
        text notes
    }

    distribution_items {
        bigint id
        bigint distribution_id
        bigint item_id
        bigint stock_batch_id
        integer quantity
        string batch_number
        date expiry_date
    }
```

Stok utama tersimpan di `stock_batches.quantity`, bukan total agregat di `items`.

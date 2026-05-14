# ER Diagram

```mermaid
erDiagram
    USERS ||--o{ PROPERTIES : submits
    USERS ||--o{ PROPERTIES : approves
    USERS ||--o{ LEADS : assigned_agent
    USERS ||--o{ LEAD_TASKS : assigned_to
    PROPERTIES ||--o{ LEADS : generates
    LEADS ||--o{ LEAD_TASKS : contains
    PROPERTIES ||--o{ MEDIA : gallery_and_floor_plans

    USERS {
        bigint id
        string name
        string email
        string phone
        json service_areas
        boolean is_active_agent
    }

    PROPERTIES {
        bigint id
        bigint submitted_by_id
        bigint approved_by_id
        string title
        string slug
        string property_type
        string status
        decimal price
        integer bedrooms
        decimal bathrooms
        integer area_sqft
        string address
        string city
        string state
        string postal_code
        string country
        decimal latitude
        decimal longitude
        json amenities
        string virtual_tour_url
        string floor_plan_url
        boolean featured
        timestamp approved_at
        timestamp rejected_at
        text rejection_note
        longtext searchable_text
    }

    LEADS {
        bigint id
        bigint property_id
        bigint assigned_agent_id
        string buyer_name
        string buyer_email
        string buyer_phone
        string stage
        decimal budget_min
        decimal budget_max
        timestamp follow_up_at
        text notes
        string source
    }

    LEAD_TASKS {
        bigint id
        bigint lead_id
        bigint assigned_to_id
        string title
        string status
        timestamp due_at
    }
```

## Notes

- `users` is the shared identity table for buyers, agents, and admins.
- `properties` stores listing metadata while images and floor plans live in Spatie Media Library.
- `searchable_text` supports full-text search on MySQL and MariaDB.
- `approved_at`, `rejected_at`, and `rejection_note` drive the listing approval workflow.


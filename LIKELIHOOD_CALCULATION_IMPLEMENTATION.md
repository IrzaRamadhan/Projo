# Automatic Likelihood Calculation Feature

## Overview

Fitur ini menambahkan kalkulasi otomatis untuk "Level Kemungkinan" pada form create Asset SDM berdasarkan jabatan dan sertifikat kompetensi yang dimiliki.

## Components Implemented

### 1. API Controller

**File:** `app/Http/Controllers/API/LikelihoodController.php`

- **Endpoint:** `POST /api/calculate-likelihood`
- **Method:** `calculateLikelihood(Request $request)`
- **Logic:**
  - Mengambil jabatan_id dan array kompetensi_ids
  - Menghitung poin kompetensi berdasarkan tabel `jabatan_kompetensi`
  - Core competency = 1 poin, Supportive competency = 0.5 poin
  - Mapping poin ke level likelihood (1-5)

### 2. Route Configuration

**File:** `routes/api.php`

```php
Route::post('/calculate-likelihood', 'App\Http\Controllers\API\LikelihoodController@calculateLikelihood');
```

### 3. Frontend JavaScript Integration

**File:** `resources/views/admin/asset-sdm/create.blade.php`

**Functions added:**

- `calculateLikelihood()` - Main function to call API and update likelihood values
- `updateRiskCalculation(riskIndex)` - Updates risk calculation for specific risk assessment

**Event Listeners:**

- `jabatan_id` change event - Triggers likelihood recalculation
- Certificate `kompetensi_id` change events - Triggers likelihood recalculation
- Level dampak change events - Triggers risk calculation update

## Algorithm Details

### Likelihood Calculation

```
Points Calculation:
- For each certificate competency:
  - If competency is mapped to selected position (jabatan):
    - Core competency: +1 point
    - Supportive competency: +0.5 point

Likelihood Mapping:
- Points >= 3.5 → Likelihood Level 1 (Sangat Rendah)
- Points >= 2.5 → Likelihood Level 2
- Points >= 1.5 → Likelihood Level 3
- Points >= 0.5 → Likelihood Level 4
- Points < 0.5 → Likelihood Level 5 (Sangat Tinggi)
```

### Risk Calculation Matrix

The system uses a 5x5 risk matrix to calculate "Besaran Risiko" from likelihood and impact levels.

## User Experience

1. **Initial State:** All risk assessments start with likelihood = 5 (highest risk)
2. **Position Selection:** When user selects a position, likelihood is recalculated
3. **Certificate Addition:** When user adds certificates, likelihood is recalculated
4. **Real-time Updates:** All risk assessments update simultaneously
5. **Visual Feedback:** Readonly fields with auto-calculation labels

## Technical Features

- **CSRF Protection:** Uses Laravel's built-in CSRF token
- **Error Handling:** Graceful fallback if API fails
- **Event Delegation:** Handles dynamically added certificate forms
- **Debouncing:** Uses setTimeout to prevent excessive API calls
- **Validation:** Backend validates jabatan_id and kompetensi_ids

## Testing

Use the test file at `/public/test-likelihood.html` to test the API endpoint directly:

```
http://127.0.0.1:8001/test-likelihood.html
```

## Database Dependencies

Requires these tables and relationships:

- `jabatans` - Position master data
- `kompetensis` - Competency master data
- `jabatan_kompetensi` - Mapping between positions and competencies with core/supportive flag
- `asset_sdms` - Asset SDM main table
- `asset_sdm_certificates` - Certificate details
- `risk_assessments` - Risk assessment records

## Future Enhancements

1. **Caching:** Cache competency calculations for better performance
2. **Batch Updates:** Update multiple risk assessments in single API call
3. **Validation Rules:** Add business logic validation for competency requirements
4. **Audit Trail:** Track likelihood calculation changes
5. **Configuration:** Make likelihood thresholds configurable

## Usage Example

1. User opens Asset SDM create form
2. Selects position: "Software Engineer" (jabatan_id: 1)
3. Adds certificates with competencies: "Programming" (Core), "Database" (Supportive)
4. System calculates: 1 + 0.5 = 1.5 points → Likelihood Level 3
5. All risk assessments automatically update to use likelihood level 3
6. Risk calculations update based on new likelihood and selected impact levels

# BhrSdk\SchedulingApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**schedulingApproveShiftClaim()**](SchedulingApi.md#schedulingApproveShiftClaim) | **POST** /api/v1/scheduling/shift-claims/{claimId}/approve | Approve a Shift Claim |
| [**schedulingCreateSchedule()**](SchedulingApi.md#schedulingCreateSchedule) | **POST** /api/v1/scheduling/schedules | Create Schedule |
| [**schedulingCreateShift()**](SchedulingApi.md#schedulingCreateShift) | **POST** /api/v1/scheduling/shifts | Create Shift |
| [**schedulingCreateShiftClaim()**](SchedulingApi.md#schedulingCreateShiftClaim) | **POST** /api/v1/scheduling/shift-claims | Claim a Shift |
| [**schedulingDeclineShiftClaim()**](SchedulingApi.md#schedulingDeclineShiftClaim) | **POST** /api/v1/scheduling/shift-claims/{claimId}/decline | Decline a Shift Claim |
| [**schedulingDeleteSchedule()**](SchedulingApi.md#schedulingDeleteSchedule) | **DELETE** /api/v1/scheduling/schedules/{id} | Delete Schedule |
| [**schedulingDeleteShift()**](SchedulingApi.md#schedulingDeleteShift) | **DELETE** /api/v1/scheduling/shifts/{id} | Delete Shift |
| [**schedulingEvaluateShiftClaims()**](SchedulingApi.md#schedulingEvaluateShiftClaims) | **POST** /api/v1/scheduling/shift-claims/evaluate | Evaluate Shift Claims |
| [**schedulingGetSchedule()**](SchedulingApi.md#schedulingGetSchedule) | **GET** /api/v1/scheduling/schedules/{id} | Get Schedule |
| [**schedulingGetSchedulePdf()**](SchedulingApi.md#schedulingGetSchedulePdf) | **GET** /api/v1/scheduling/schedules/{id}/pdf | Get Schedule PDF |
| [**schedulingGetShift()**](SchedulingApi.md#schedulingGetShift) | **GET** /api/v1/scheduling/shifts/{id} | Get Shift |
| [**schedulingListOpenShifts()**](SchedulingApi.md#schedulingListOpenShifts) | **GET** /api/v1/scheduling/open-shifts | List Open Shifts |
| [**schedulingListSchedules()**](SchedulingApi.md#schedulingListSchedules) | **GET** /api/v1/scheduling/schedules | List Schedules |
| [**schedulingListShiftAssessments()**](SchedulingApi.md#schedulingListShiftAssessments) | **GET** /api/v1/scheduling/shift-assessments | List Shift Assessments |
| [**schedulingListShiftClaims()**](SchedulingApi.md#schedulingListShiftClaims) | **GET** /api/v1/scheduling/shift-claims | List Shift Claims |
| [**schedulingListShifts()**](SchedulingApi.md#schedulingListShifts) | **GET** /api/v1/scheduling/shifts | List Shifts |
| [**schedulingListTimezones()**](SchedulingApi.md#schedulingListTimezones) | **GET** /api/v1/scheduling/timezones | List Timezones |
| [**schedulingPublishShifts()**](SchedulingApi.md#schedulingPublishShifts) | **POST** /api/v1/scheduling/shifts/publish | Publish Shifts |
| [**schedulingUpdateSchedule()**](SchedulingApi.md#schedulingUpdateSchedule) | **PATCH** /api/v1/scheduling/schedules/{id} | Update Schedule |
| [**schedulingUpdateShift()**](SchedulingApi.md#schedulingUpdateShift) | **PATCH** /api/v1/scheduling/shifts/{id} | Update Shift |
| [**schedulingWithdrawShiftClaim()**](SchedulingApi.md#schedulingWithdrawShiftClaim) | **POST** /api/v1/scheduling/shift-claims/{claimId}/withdraw | Withdraw a Shift Claim |


## `schedulingApproveShiftClaim()`

```php
schedulingApproveShiftClaim($claim_id): \BhrSdk\Model\SchedulingSchedulingShiftClaimV1
```

Approve a Shift Claim

A manager approves a pending claim, assigning the claimant to the shift at once, with no publish. The shift may already have started, and a pending claim can be approved at any time after that. The assignment is checked again against current schedules, since they may have changed since the claim was made. A success body is the approved claim only, with no evaluation data. When approval fills the last open spot, the other pending claims on the shift may now be `declined` with `shift_filled`; they are not in this response, and `GET /shift-claims` shows them. A claim the caller cannot see answers `404` exactly as a claim that does not exist, and a caller who can see it but may not edit the shift gets `403`. `shift_not_claimable` means the claim's shift is no longer published. Approving fails with `open_shifts_disabled` while Open Shifts is off.  OAuth Scopes: scheduling:shifts.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$claim_id = 'claim_id_example'; // string | The ID of the claim to approve.

try {
    $result = $apiInstance->schedulingApproveShiftClaim($claim_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingApproveShiftClaim: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **claim_id** | **string**| The ID of the claim to approve. | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftClaimV1**](../Model/SchedulingSchedulingShiftClaimV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingCreateSchedule()`

```php
schedulingCreateSchedule($scheduling_create_schedule_request_v1): \BhrSdk\Model\SchedulingScheduleV1
```

Create Schedule

Creates a new schedule for the company. Rejects duplicate schedule data for the same location and configuration.  OAuth Scopes: scheduling:schedules.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$scheduling_create_schedule_request_v1 = new \BhrSdk\Model\SchedulingCreateScheduleRequestV1(); // \BhrSdk\Model\SchedulingCreateScheduleRequestV1

try {
    $result = $apiInstance->schedulingCreateSchedule($scheduling_create_schedule_request_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingCreateSchedule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scheduling_create_schedule_request_v1** | [**\BhrSdk\Model\SchedulingCreateScheduleRequestV1**](../Model/SchedulingCreateScheduleRequestV1.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingScheduleV1**](../Model/SchedulingScheduleV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingCreateShift()`

```php
schedulingCreateShift($scheduling_create_scheduling_shift_request_v1): \BhrSdk\Model\SchedulingSchedulingShiftV1
```

Create Shift

Creates a new shift in the specified schedule. While Open Shifts is enabled, a shift created as published must have at least one employee assigned or allow claiming.  OAuth Scopes: scheduling:shifts.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$scheduling_create_scheduling_shift_request_v1 = new \BhrSdk\Model\SchedulingCreateSchedulingShiftRequestV1(); // \BhrSdk\Model\SchedulingCreateSchedulingShiftRequestV1

try {
    $result = $apiInstance->schedulingCreateShift($scheduling_create_scheduling_shift_request_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingCreateShift: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scheduling_create_scheduling_shift_request_v1** | [**\BhrSdk\Model\SchedulingCreateSchedulingShiftRequestV1**](../Model/SchedulingCreateSchedulingShiftRequestV1.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftV1**](../Model/SchedulingSchedulingShiftV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingCreateShiftClaim()`

```php
schedulingCreateShiftClaim($scheduling_create_scheduling_shift_claim_v1): \BhrSdk\Model\SchedulingSchedulingShiftClaimV1
```

Claim a Shift

Claims a shift for the authenticated employee. There is no employee parameter: the claimant is always the caller, and a caller with no employee record gets `claimant_not_an_employee`. When the shift requires approval the claim is created `pending` and the employee is not assigned. Otherwise the claim is `approved` and the employee is assigned in the same request. A recurring occurrence is identified by a composite ID, `<definitionUuid>_<Ymd\\THis>`, and can be claimed once it has a row; an occurrence that has no row yet is not claimable and returns `shift_not_claimable`. A success body carries the claim only, with no evaluation data. Claiming fails with `open_shifts_disabled` while Open Shifts is off.  OAuth Scopes: scheduling:shifts.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$scheduling_create_scheduling_shift_claim_v1 = new \BhrSdk\Model\SchedulingCreateSchedulingShiftClaimV1(); // \BhrSdk\Model\SchedulingCreateSchedulingShiftClaimV1

try {
    $result = $apiInstance->schedulingCreateShiftClaim($scheduling_create_scheduling_shift_claim_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingCreateShiftClaim: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scheduling_create_scheduling_shift_claim_v1** | [**\BhrSdk\Model\SchedulingCreateSchedulingShiftClaimV1**](../Model/SchedulingCreateSchedulingShiftClaimV1.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftClaimV1**](../Model/SchedulingSchedulingShiftClaimV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingDeclineShiftClaim()`

```php
schedulingDeclineShiftClaim($claim_id): \BhrSdk\Model\SchedulingSchedulingShiftClaimV1
```

Decline a Shift Claim

A manager declines a pending claim. The claim stays listed as `declined` with the resolution reason `manager_denied`, and that employee cannot claim the shift again. Declining runs no evaluation and needs no open spot, so it works on a shift that is full, started, or no longer published. A claim the caller cannot see answers `404` exactly as a claim that does not exist, and a caller who can see it but may not edit the shift gets `403`. Declining fails with `open_shifts_disabled` while Open Shifts is off.  OAuth Scopes: scheduling:shifts.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$claim_id = 'claim_id_example'; // string | The ID of the claim to decline.

try {
    $result = $apiInstance->schedulingDeclineShiftClaim($claim_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingDeclineShiftClaim: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **claim_id** | **string**| The ID of the claim to decline. | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftClaimV1**](../Model/SchedulingSchedulingShiftClaimV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingDeleteSchedule()`

```php
schedulingDeleteSchedule($id)
```

Delete Schedule

Deletes a schedule by its UUID. Unworked shifts will be deleted as a result.  OAuth Scopes: scheduling:schedules.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The schedule UUID

try {
    $apiInstance->schedulingDeleteSchedule($id);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingDeleteSchedule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The schedule UUID | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingDeleteShift()`

```php
schedulingDeleteShift($id, $recurrence_edit_option)
```

Delete Shift

Deletes a shift by its UUID or composite recurrence ID. Use `recurrenceEditOption` to control the scope to delete one or many consecutive recurring shifts  OAuth Scopes: scheduling:shifts.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The shift UUID, or the projected shift composite ID.
$recurrence_edit_option = future; // string | How should the shift be deleted? Choose 'instance' for deleting a single target shift,    'future' for deleting the target shift and all following shifts that are in the same recurrence,    'all' for deleting all shifts starting from now that are in the same recurrence as the target shift.

try {
    $apiInstance->schedulingDeleteShift($id, $recurrence_edit_option);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingDeleteShift: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The shift UUID, or the projected shift composite ID. | |
| **recurrence_edit_option** | **string**| How should the shift be deleted? Choose &#39;instance&#39; for deleting a single target shift,    &#39;future&#39; for deleting the target shift and all following shifts that are in the same recurrence,    &#39;all&#39; for deleting all shifts starting from now that are in the same recurrence as the target shift. | [optional] [default to &#39;instance&#39;] |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingEvaluateShiftClaims()`

```php
schedulingEvaluateShiftClaims($scheduling_evaluate_shift_claims_v1): \BhrSdk\Model\SchedulingSchedulingShiftClaimEvaluationBatchV1
```

Evaluate Shift Claims

Asks what the scheduling rules say about a claim, without writing anything. A proposal item gives an `employeeId` and a `shiftId` and asks what happens if the employee took the shift, and a reference item gives a `shiftClaimId` and asks whether that pending claim could be approved. Each item names the `actions` to decide, and gets one evaluation per action, evaluated with the shift's published times and the employee's published commitments. A reference is evaluated for its claimant and shift as they are now. The operation writes nothing and reserves nothing. A result never authorizes a write: claiming and approving evaluate again when they commit. An employee is evaluated for the shifts `GET /api/v1/scheduling/open-shifts` would list for them, so a shift that is not open to the employee, or a projected occurrence that has no row yet, fails its item with `invalid_shift_id`. The one exception is a shift starting on a day the employee has no active employment status: the list leaves it out, and this operation evaluates it and blocks it with `EMPLOYEE_NOT_ACTIVE`, or with `RESTRICTED_REASON` when the caller may not see the employee's employment status. A reference is accepted for exactly the claims `GET /api/v1/scheduling/shift-claims` would show the caller. An employee, shift or claim that does not exist and one the caller may not see fail identically. A blocked outcome is shown to the claimant and the approver alike, and findings and coverage a caller may not see are withheld. Returns `200` when every item was evaluated and `207` when any item failed, including when every item did. A request holds at most 100 items, and proposals and references may be mixed. Evaluating fails with `open_shifts_disabled` while Open Shifts is off.  OAuth Scopes: scheduling:shifts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$scheduling_evaluate_shift_claims_v1 = new \BhrSdk\Model\SchedulingEvaluateShiftClaimsV1(); // \BhrSdk\Model\SchedulingEvaluateShiftClaimsV1

try {
    $result = $apiInstance->schedulingEvaluateShiftClaims($scheduling_evaluate_shift_claims_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingEvaluateShiftClaims: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scheduling_evaluate_shift_claims_v1** | [**\BhrSdk\Model\SchedulingEvaluateShiftClaimsV1**](../Model/SchedulingEvaluateShiftClaimsV1.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftClaimEvaluationBatchV1**](../Model/SchedulingSchedulingShiftClaimEvaluationBatchV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingGetSchedule()`

```php
schedulingGetSchedule($id): \BhrSdk\Model\SchedulingScheduleV1
```

Get Schedule

Retrieves a specific schedule by its UUID. Schedules organize shifts for employees.  OAuth Scopes: scheduling:schedules, time_tracking

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The ID of the schedule

try {
    $result = $apiInstance->schedulingGetSchedule($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingGetSchedule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The ID of the schedule | |

### Return type

[**\BhrSdk\Model\SchedulingScheduleV1**](../Model/SchedulingScheduleV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingGetSchedulePdf()`

```php
schedulingGetSchedulePdf($id, $start_ymd, $end_ymd, $group_by, $employee_ids, $include_employees_without_shifts, $include_holidays, $include_time_off)
```

Get Schedule PDF

Generates and streams a PDF of the schedule view for the given schedule and date range.  OAuth Scopes: scheduling:schedules

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The schedule ID
$start_ymd = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date in YYYY-MM-DD format
$end_ymd = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date in YYYY-MM-DD format
$group_by = 'group_by_example'; // string | Group employees by this field
$employee_ids = array('employee_ids_example'); // string[] | Filter by employee IDs. Pass the string \"null\" as an element to include open shifts.
$include_employees_without_shifts = false; // bool | Whether to include employees who have no shifts in the date range
$include_holidays = false; // bool | Whether to include holidays in the PDF
$include_time_off = false; // bool | Whether to include time-off entries in the PDF

try {
    $apiInstance->schedulingGetSchedulePdf($id, $start_ymd, $end_ymd, $group_by, $employee_ids, $include_employees_without_shifts, $include_holidays, $include_time_off);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingGetSchedulePdf: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The schedule ID | |
| **start_ymd** | **\DateTime**| Start date in YYYY-MM-DD format | |
| **end_ymd** | **\DateTime**| End date in YYYY-MM-DD format | |
| **group_by** | **string**| Group employees by this field | [optional] |
| **employee_ids** | [**string[]**](../Model/string.md)| Filter by employee IDs. Pass the string \&quot;null\&quot; as an element to include open shifts. | [optional] |
| **include_employees_without_shifts** | **bool**| Whether to include employees who have no shifts in the date range | [optional] [default to false] |
| **include_holidays** | **bool**| Whether to include holidays in the PDF | [optional] [default to false] |
| **include_time_off** | **bool**| Whether to include time-off entries in the PDF | [optional] [default to false] |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/pdf`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingGetShift()`

```php
schedulingGetShift($id): \BhrSdk\Model\SchedulingSchedulingShiftV1
```

Get Shift

Retrieves a single shift by its UUID. Returns the full shift object including recurrence settings, assigned employee IDs, and status. Returns 404 if the shift does not exist or has been deleted.  OAuth Scopes: scheduling:shifts, time_tracking

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The shift uuid

try {
    $result = $apiInstance->schedulingGetShift($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingGetShift: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The shift uuid | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftV1**](../Model/SchedulingSchedulingShiftV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingListOpenShifts()`

```php
schedulingListOpenShifts($filter, $sort, $page, $page_size): \BhrSdk\Model\SchedulingOpenShiftListResponseV1
```

List Open Shifts

Lists the open shifts the authenticated employee could claim: published, claimable shifts on the employee's schedules that have not started, have a spot left, are not already assigned to them, and start on a day the employee has an active employment status. A shift the employee was previously declined for stays listed. Rows carry no evaluation; evaluate them with POST /api/v1/scheduling/shift-claims/evaluate. There is no employee parameter, and a caller without an employee record gets an empty list, as does every caller while Open Shifts is off. The filter must bound start or end from below and above, within 31 days.  OAuth Scopes: scheduling:shifts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = start ge 2026-01-01T00:00:00Z and start lt 2026-01-08T00:00:00Z; // string | OData v4 filter expression. Required: a date window on start or end, bounded below (ge, gt, eq) and above (le, lt, eq), at most 31 days wide. Allowed fields: id, scheduleId, name, start, end, claimsRequireApproval.
$sort = 'sort_example'; // string | Sort expression on any filterable field (e.g. start desc). Defaults to start ascending.
$page = 1; // int | The starting page for pagination.
$page_size = 100; // int | The number of items to be returned. Maximum 100.

try {
    $result = $apiInstance->schedulingListOpenShifts($filter, $sort, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingListOpenShifts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData v4 filter expression. Required: a date window on start or end, bounded below (ge, gt, eq) and above (le, lt, eq), at most 31 days wide. Allowed fields: id, scheduleId, name, start, end, claimsRequireApproval. | |
| **sort** | **string**| Sort expression on any filterable field (e.g. start desc). Defaults to start ascending. | [optional] |
| **page** | **int**| The starting page for pagination. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to be returned. Maximum 100. | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\SchedulingOpenShiftListResponseV1**](../Model/SchedulingOpenShiftListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingListSchedules()`

```php
schedulingListSchedules($filter, $sort, $page, $page_size): \BhrSdk\Model\SchedulingScheduleListResponseV1
```

List Schedules

Retrieves a paginated list of all schedules for the company. Supports optional OData-style filtering and sorting.  OAuth Scopes: scheduling:schedules, time_tracking

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = 'filter_example'; // string | OData filter expression applied to schedules. Supported operators: `eq` (equals, use `eq null` to match NULL), `ne` (not equals, use `ne null` to match NOT NULL), `lt` (less than), `le` (less than or equal), `gt` (greater than), `ge` (greater than or equal), `in` (value in list), `and` (combine clauses). Not supported: `or`, `not`, parenthesized grouping. Filterable fields: `id`, `name`, `locationId`, `timezone`, `startOfWeek`, `earlyClockInThreshold`, `lateClockInThreshold`, `earlyClockOutThreshold`, `lateClockOutThreshold`, `createdAt`, `updatedAt`, `deletedAt`. Examples: `name eq 'Default Schedule'`, `deletedAt eq null`, `name eq 'Default Schedule' and locationId in (1, 2)`.
$sort = 'sort_example'; // string | Sorting options. Supported sorts are: name, locationId, timezone, startOfWeek, earlyClockInThreshold, lateClockInThreshold, earlyClockOutThreshold, lateClockOutThreshold, createdAt, updatedAt, deletedAt
$page = 1; // int | The starting page for pagination
$page_size = 100; // int | The number of items to be returned

try {
    $result = $apiInstance->schedulingListSchedules($filter, $sort, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingListSchedules: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData filter expression applied to schedules. Supported operators: &#x60;eq&#x60; (equals, use &#x60;eq null&#x60; to match NULL), &#x60;ne&#x60; (not equals, use &#x60;ne null&#x60; to match NOT NULL), &#x60;lt&#x60; (less than), &#x60;le&#x60; (less than or equal), &#x60;gt&#x60; (greater than), &#x60;ge&#x60; (greater than or equal), &#x60;in&#x60; (value in list), &#x60;and&#x60; (combine clauses). Not supported: &#x60;or&#x60;, &#x60;not&#x60;, parenthesized grouping. Filterable fields: &#x60;id&#x60;, &#x60;name&#x60;, &#x60;locationId&#x60;, &#x60;timezone&#x60;, &#x60;startOfWeek&#x60;, &#x60;earlyClockInThreshold&#x60;, &#x60;lateClockInThreshold&#x60;, &#x60;earlyClockOutThreshold&#x60;, &#x60;lateClockOutThreshold&#x60;, &#x60;createdAt&#x60;, &#x60;updatedAt&#x60;, &#x60;deletedAt&#x60;. Examples: &#x60;name eq &#39;Default Schedule&#39;&#x60;, &#x60;deletedAt eq null&#x60;, &#x60;name eq &#39;Default Schedule&#39; and locationId in (1, 2)&#x60;. | [optional] |
| **sort** | **string**| Sorting options. Supported sorts are: name, locationId, timezone, startOfWeek, earlyClockInThreshold, lateClockInThreshold, earlyClockOutThreshold, lateClockOutThreshold, createdAt, updatedAt, deletedAt | [optional] |
| **page** | **int**| The starting page for pagination | [optional] [default to 1] |
| **page_size** | **int**| The number of items to be returned | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\SchedulingScheduleListResponseV1**](../Model/SchedulingScheduleListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingListShiftAssessments()`

```php
schedulingListShiftAssessments($filter, $sort, $page, $page_size): \BhrSdk\Model\SchedulingShiftAssessmentListResponseV1
```

List Shift Assessments

Lists shift assessments matching the given filters. A filter is required and must include at least one of: employeeId, shiftId, or a date filter (eq/gt/ge/lt/le on date). Results are scoped to the assessments the authenticated user may view.  OAuth Scopes: scheduling:shifts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = 'filter_example'; // string | OData v4 filter expression. Must include at least one of: employeeId eq {int}, shiftId eq {uuid}, or a date filter (eq/ge/gt/le/lt on date). Allowed fields: employeeId, shiftId, date.
$sort = 'sort_example'; // string | Sort expression (e.g. date desc).
$page = 1; // int | The starting page for pagination.
$page_size = 100; // int | The number of items to be returned. Maximum 1000.

try {
    $result = $apiInstance->schedulingListShiftAssessments($filter, $sort, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingListShiftAssessments: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData v4 filter expression. Must include at least one of: employeeId eq {int}, shiftId eq {uuid}, or a date filter (eq/ge/gt/le/lt on date). Allowed fields: employeeId, shiftId, date. | [optional] |
| **sort** | **string**| Sort expression (e.g. date desc). | [optional] |
| **page** | **int**| The starting page for pagination. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to be returned. Maximum 1000. | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\SchedulingShiftAssessmentListResponseV1**](../Model/SchedulingShiftAssessmentListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingListShiftClaims()`

```php
schedulingListShiftClaims($filter, $sort, $page, $page_size): \BhrSdk\Model\SchedulingShiftClaimListResponseV1
```

List Shift Claims

Lists shift claims. Employees see their own claims; managers also see claims on the schedules they manage; scheduling administrators see every claim. Filters are optional, and the same visibility applies whatever filter is passed. Rows carry no evaluation data. Withdrawn and declined claims stay listed. An employee's own pending claims are always listed, whatever the date of the claimed shift, and their closed claims stay listed until that date has passed in the shift's timezone and are absent after; claims on schedules a manager manages are not bounded by date. Results are oldest first unless sorted, and the list is empty while Open Shifts is off.  OAuth Scopes: scheduling:shifts

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = shiftId in ('019aa09f-0712-74cb-9186-8ad0eb6038dc') and status eq 'pending'; // string | OData v4 filter expression. Allowed fields: id, shiftId, employeeId, status, resolutionReason, createdAt, updatedAt, shiftStart, shiftEnd. shiftStart and shiftEnd are the claimed shift's start and end. They take ISO 8601 date-times, compared in UTC. A date alone is read as midnight UTC; a value with a time must carry an offset (Z or ±HH:MM). They only narrow the results.
$sort = 'sort_example'; // string | Sort expression on any filterable field (e.g. createdAt desc). Defaults to createdAt ascending.
$page = 1; // int | The starting page for pagination.
$page_size = 100; // int | The number of items to be returned. Maximum 100.

try {
    $result = $apiInstance->schedulingListShiftClaims($filter, $sort, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingListShiftClaims: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData v4 filter expression. Allowed fields: id, shiftId, employeeId, status, resolutionReason, createdAt, updatedAt, shiftStart, shiftEnd. shiftStart and shiftEnd are the claimed shift&#39;s start and end. They take ISO 8601 date-times, compared in UTC. A date alone is read as midnight UTC; a value with a time must carry an offset (Z or ±HH:MM). They only narrow the results. | [optional] |
| **sort** | **string**| Sort expression on any filterable field (e.g. createdAt desc). Defaults to createdAt ascending. | [optional] |
| **page** | **int**| The starting page for pagination. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to be returned. Maximum 100. | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\SchedulingShiftClaimListResponseV1**](../Model/SchedulingShiftClaimListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingListShifts()`

```php
schedulingListShifts($ids, $start, $end, $employee_ids, $schedule_ids, $statuses, $page, $page_size): \BhrSdk\Model\SchedulingShiftListResponseV1
```

List Shifts

Lists shifts matching the given filters. Either provide `ids` (ignores all other filters) or provide `start`, `end`, and at least one of `employeeIds` or `scheduleIds`. The time window must be no longer than 1 month. Defaults to returning planned and published shifts.  OAuth Scopes: scheduling:shifts, time_tracking

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$ids = array('ids_example'); // string[] | Filter by shift IDs, as either a comma-separated string (e.g. id1,id2) or an array. If provided, other filters are ignored.
$start = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start datetime for the shift window (ISO-8601 datetime string). Required if ids not provided.
$end = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End datetime for the shift window (ISO-8601 datetime string). Required if ids not provided.
$employee_ids = array('employee_ids_example'); // string[] | Filter by employee IDs, as either a comma-separated string (e.g. 10,20) or an array. Use the string \"null\" as a value to include unassigned shifts (e.g. employeeIds=10,null).
$schedule_ids = array('schedule_ids_example'); // string[] | Filter by schedule IDs, as either a comma-separated string (e.g. id1,id2) or an array.
$statuses = array('statuses_example'); // string[] | Filter by shift statuses, as either a comma-separated string (e.g. planned,published) or an array.
$page = 1; // int | The starting page for pagination.
$page_size = 1000; // int | The number of items to be returned.

try {
    $result = $apiInstance->schedulingListShifts($ids, $start, $end, $employee_ids, $schedule_ids, $statuses, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingListShifts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **ids** | [**string[]**](../Model/string.md)| Filter by shift IDs, as either a comma-separated string (e.g. id1,id2) or an array. If provided, other filters are ignored. | [optional] |
| **start** | **\DateTime**| Start datetime for the shift window (ISO-8601 datetime string). Required if ids not provided. | [optional] |
| **end** | **\DateTime**| End datetime for the shift window (ISO-8601 datetime string). Required if ids not provided. | [optional] |
| **employee_ids** | [**string[]**](../Model/string.md)| Filter by employee IDs, as either a comma-separated string (e.g. 10,20) or an array. Use the string \&quot;null\&quot; as a value to include unassigned shifts (e.g. employeeIds&#x3D;10,null). | [optional] |
| **schedule_ids** | [**string[]**](../Model/string.md)| Filter by schedule IDs, as either a comma-separated string (e.g. id1,id2) or an array. | [optional] |
| **statuses** | [**string[]**](../Model/string.md)| Filter by shift statuses, as either a comma-separated string (e.g. planned,published) or an array. | [optional] |
| **page** | **int**| The starting page for pagination. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to be returned. | [optional] [default to 1000] |

### Return type

[**\BhrSdk\Model\SchedulingShiftListResponseV1**](../Model/SchedulingShiftListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingListTimezones()`

```php
schedulingListTimezones($filter, $sort, $page, $page_size): \BhrSdk\Model\SchedulingTimezoneListResponseV1
```

List Timezones

Returns a paginated list of timezones available for use when creating or editing schedules. Supports OData-style filtering on the `name` field.  OAuth Scopes: scheduling:schedules, time_tracking

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = 'filter_example'; // string | OData filter expression applied to the `name` field. Supported operators: `eq` (exact match), `ne` (exclude), `and` (combine clauses). Supported string functions: `contains`, `startswith`, `endswith` (all case-insensitive). Not supported: `or`, `not`, parenthesized grouping. Examples: `name eq 'America/Denver'`, `name ne 'UTC'`, `contains(name, 'America')`, `startswith(name, 'US/')`, `endswith(name, 'York')`.
$sort = 'sort_example'; // string | Sorting options. Supported sort fields: `name` (alphabetical), `offset` (numeric UTC offset). Example: `name asc` or `offset desc`
$page = 1; // int | The starting page for pagination. Defaults to 1.
$page_size = 100; // int | The number of items to be returned. Defaults to 100.

try {
    $result = $apiInstance->schedulingListTimezones($filter, $sort, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingListTimezones: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData filter expression applied to the &#x60;name&#x60; field. Supported operators: &#x60;eq&#x60; (exact match), &#x60;ne&#x60; (exclude), &#x60;and&#x60; (combine clauses). Supported string functions: &#x60;contains&#x60;, &#x60;startswith&#x60;, &#x60;endswith&#x60; (all case-insensitive). Not supported: &#x60;or&#x60;, &#x60;not&#x60;, parenthesized grouping. Examples: &#x60;name eq &#39;America/Denver&#39;&#x60;, &#x60;name ne &#39;UTC&#39;&#x60;, &#x60;contains(name, &#39;America&#39;)&#x60;, &#x60;startswith(name, &#39;US/&#39;)&#x60;, &#x60;endswith(name, &#39;York&#39;)&#x60;. | [optional] |
| **sort** | **string**| Sorting options. Supported sort fields: &#x60;name&#x60; (alphabetical), &#x60;offset&#x60; (numeric UTC offset). Example: &#x60;name asc&#x60; or &#x60;offset desc&#x60; | [optional] |
| **page** | **int**| The starting page for pagination. Defaults to 1. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to be returned. Defaults to 100. | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\SchedulingTimezoneListResponseV1**](../Model/SchedulingTimezoneListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingPublishShifts()`

```php
schedulingPublishShifts($scheduling_publish_shifts_request): \BhrSdk\Model\SchedulingPublishShiftsResultV1
```

Publish Shifts

Publishes one or more planned shifts, making them visible to employees. A shift that cannot be published, such as one with a scheduling conflict or one with no one assigned and claiming off, is skipped and reported as a failure with a reason. Returns 200 if all shifts succeed, 207 if some shifts failed, or 409 if all shifts failed.  OAuth Scopes: scheduling:shifts.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$scheduling_publish_shifts_request = new \BhrSdk\Model\SchedulingPublishShiftsRequest(); // \BhrSdk\Model\SchedulingPublishShiftsRequest

try {
    $result = $apiInstance->schedulingPublishShifts($scheduling_publish_shifts_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingPublishShifts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **scheduling_publish_shifts_request** | [**\BhrSdk\Model\SchedulingPublishShiftsRequest**](../Model/SchedulingPublishShiftsRequest.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingPublishShiftsResultV1**](../Model/SchedulingPublishShiftsResultV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingUpdateSchedule()`

```php
schedulingUpdateSchedule($id, $scheduling_update_schedule_request_v1): \BhrSdk\Model\SchedulingScheduleV1
```

Update Schedule

Partially updates an existing schedule by its UUID. Fields not provided retain their existing values.  OAuth Scopes: scheduling:schedules.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The schedule UUID
$scheduling_update_schedule_request_v1 = new \BhrSdk\Model\SchedulingUpdateScheduleRequestV1(); // \BhrSdk\Model\SchedulingUpdateScheduleRequestV1

try {
    $result = $apiInstance->schedulingUpdateSchedule($id, $scheduling_update_schedule_request_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingUpdateSchedule: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The schedule UUID | |
| **scheduling_update_schedule_request_v1** | [**\BhrSdk\Model\SchedulingUpdateScheduleRequestV1**](../Model/SchedulingUpdateScheduleRequestV1.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingScheduleV1**](../Model/SchedulingScheduleV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingUpdateShift()`

```php
schedulingUpdateShift($id, $scheduling_update_scheduling_shift_request_v1): \BhrSdk\Model\SchedulingSchedulingShiftV1
```

Update Shift

Updates a shift by its UUID. Fields not provided will retain their existing values. For published shifts, changes are not applied directly — they are stored as pending (`unpublishedChanges`) and take effect when the shift is published. `recurrenceEditOption` is required when the shift already has recurrence settings; ALL and FUTURE edits propagate to published sibling occurrences the same way, staging changes rather than applying them immediately. Sibling shifts may be permanently removed if they no longer conform to changed recurrence fields. If `updatedAt` is provided and no longer matches the stored value, the update is rejected with 409.  OAuth Scopes: scheduling:shifts.write, time_tracking.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string | The shift uuid
$scheduling_update_scheduling_shift_request_v1 = new \BhrSdk\Model\SchedulingUpdateSchedulingShiftRequestV1(); // \BhrSdk\Model\SchedulingUpdateSchedulingShiftRequestV1

try {
    $result = $apiInstance->schedulingUpdateShift($id, $scheduling_update_scheduling_shift_request_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingUpdateShift: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**| The shift uuid | |
| **scheduling_update_scheduling_shift_request_v1** | [**\BhrSdk\Model\SchedulingUpdateSchedulingShiftRequestV1**](../Model/SchedulingUpdateSchedulingShiftRequestV1.md)|  | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftV1**](../Model/SchedulingSchedulingShiftV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `schedulingWithdrawShiftClaim()`

```php
schedulingWithdrawShiftClaim($claim_id): \BhrSdk\Model\SchedulingSchedulingShiftClaimV1
```

Withdraw a Shift Claim

The claiming employee withdraws their own pending claim. The claim stays listed as `withdrawn`, and claiming the shift again creates a new claim. A claim the caller cannot see answers `404` exactly as a claim that does not exist. A manager who can see a claim they do not own gets `403`. Withdrawing works on a shift that has already started. Withdrawing fails with `open_shifts_disabled` while Open Shifts is off.  OAuth Scopes: scheduling:shifts.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\SchedulingApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$claim_id = 'claim_id_example'; // string | The ID of the claim to withdraw.

try {
    $result = $apiInstance->schedulingWithdrawShiftClaim($claim_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling SchedulingApi->schedulingWithdrawShiftClaim: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **claim_id** | **string**| The ID of the claim to withdraw. | |

### Return type

[**\BhrSdk\Model\SchedulingSchedulingShiftClaimV1**](../Model/SchedulingSchedulingShiftClaimV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

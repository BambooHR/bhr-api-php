# BhrSdk\TimeOffApi

All URIs are relative to https://companySubDomain.bamboohr.com, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**adjustTimeOffBalance()**](TimeOffApi.md#adjustTimeOffBalance) | **PUT** /api/v1/employees/{employeeId}/time_off/balance_adjustment | Adjust Time Off Balance |
| [**assignEmployeeTimeOffPolicy()**](TimeOffApi.md#assignEmployeeTimeOffPolicy) | **POST** /api/v1/employees/{employeeId}/time-off/policies | Assign Employee Time Off Policy |
| [**assignTimeOffPoliciesV1()**](TimeOffApi.md#assignTimeOffPoliciesV1) | **PUT** /api/v1/employees/{employeeId}/time_off/policies | Assign Time Off Policies (v1) |
| [**assignTimeOffPoliciesV11()**](TimeOffApi.md#assignTimeOffPoliciesV11) | **PUT** /api/v1_1/employees/{employeeId}/time_off/policies | Assign Time Off Policies (v1.1) |
| [**bulkUnassignEmployeeTimeOffPolicies()**](TimeOffApi.md#bulkUnassignEmployeeTimeOffPolicies) | **POST** /api/v1/time-off/policy-assignments/bulk-delete | Bulk Unassign Employee Time Off Policies |
| [**createTimeOffCategory()**](TimeOffApi.md#createTimeOffCategory) | **POST** /api/v1/time-off/categories | Create Time Off Category |
| [**createTimeOffHistory()**](TimeOffApi.md#createTimeOffHistory) | **PUT** /api/v1/employees/{employeeId}/time_off/history | Create Time Off History Item |
| [**createTimeOffPolicy()**](TimeOffApi.md#createTimeOffPolicy) | **POST** /api/v1/time-off/policies | Create Time Off Policy |
| [**createTimeOffRequest()**](TimeOffApi.md#createTimeOffRequest) | **PUT** /api/v1/employees/{employeeId}/time_off/request | Create Time Off Request |
| [**createTimeOffRequestApproval()**](TimeOffApi.md#createTimeOffRequestApproval) | **POST** /api/v1/time-off/requests/{id}/approvals | Approve Time Off Request |
| [**createTimeOffRequestCancellation()**](TimeOffApi.md#createTimeOffRequestCancellation) | **POST** /api/v1/time-off/requests/{id}/cancellations | Cancel Time Off Request |
| [**createTimeOffRequestComment()**](TimeOffApi.md#createTimeOffRequestComment) | **POST** /api/v1/time-off/requests/{id}/comments | Create Time Off Request Comment |
| [**createTimeOffRequestDenial()**](TimeOffApi.md#createTimeOffRequestDenial) | **POST** /api/v1/time-off/requests/{id}/denials | Deny Time Off Request |
| [**createTimeOffRequestV1()**](TimeOffApi.md#createTimeOffRequestV1) | **POST** /api/v1/time-off/requests | Create Time Off Request |
| [**deleteTimeOffCategory()**](TimeOffApi.md#deleteTimeOffCategory) | **DELETE** /api/v1/time-off/categories/{id} | Delete Time Off Category |
| [**deleteTimeOffPolicy()**](TimeOffApi.md#deleteTimeOffPolicy) | **DELETE** /api/v1/time-off/policies/{id} | Delete Time Off Policy |
| [**getTimeOffBalance()**](TimeOffApi.md#getTimeOffBalance) | **GET** /api/v1/employees/{employeeId}/time_off/calculator | Get Time Off Balance |
| [**getTimeOffCategory()**](TimeOffApi.md#getTimeOffCategory) | **GET** /api/v1/time-off/categories/{id} | Get Time Off Category |
| [**getTimeOffPolicy()**](TimeOffApi.md#getTimeOffPolicy) | **GET** /api/v1/time-off/policies/{id} | Get Time Off Policy |
| [**getTimeOffRequest()**](TimeOffApi.md#getTimeOffRequest) | **GET** /api/v1/time-off/requests/{id} | Get Time Off Request |
| [**listEmployeeTimeOffPolicies()**](TimeOffApi.md#listEmployeeTimeOffPolicies) | **GET** /api/v1/employees/{employeeId}/time-off/policies | List Employee Time Off Policies |
| [**listEmployeeTimeOffPoliciesV1()**](TimeOffApi.md#listEmployeeTimeOffPoliciesV1) | **GET** /api/v1/employees/{employeeId}/time_off/policies | List Employee Time Off Policies (v1) |
| [**listEmployeeTimeOffPoliciesV11()**](TimeOffApi.md#listEmployeeTimeOffPoliciesV11) | **GET** /api/v1_1/employees/{employeeId}/time_off/policies | List Employee Time Off Policies (v1.1) |
| [**listTimeOffPolicies()**](TimeOffApi.md#listTimeOffPolicies) | **GET** /api/v1/meta/time_off/policies | List Time Off Policies |
| [**listTimeOffPoliciesV1()**](TimeOffApi.md#listTimeOffPoliciesV1) | **GET** /api/v1/time-off/policies | List Time Off Policies |
| [**listTimeOffPolicyVersions()**](TimeOffApi.md#listTimeOffPolicyVersions) | **GET** /api/v1/time-off/policies/{id}/versions | List Time Off Policy Versions |
| [**listTimeOffRequestComments()**](TimeOffApi.md#listTimeOffRequestComments) | **GET** /api/v1/time-off/requests/{id}/comments | List Time Off Request Comments |
| [**listTimeOffRequests()**](TimeOffApi.md#listTimeOffRequests) | **GET** /api/v1/time_off/requests | List Time Off Requests |
| [**listTimeOffRequestsV1()**](TimeOffApi.md#listTimeOffRequestsV1) | **GET** /api/v1/time-off/requests | List Time Off Requests |
| [**listTimeOffTypes()**](TimeOffApi.md#listTimeOffTypes) | **GET** /api/v1/meta/time_off/types | List Time Off Types |
| [**listWhosOut()**](TimeOffApi.md#listWhosOut) | **GET** /api/v1/time_off/whos_out | List Who’s Out |
| [**listWhosOutV1()**](TimeOffApi.md#listWhosOutV1) | **GET** /api/v1/whos-out | List Who&#39;s Out |
| [**unassignEmployeeTimeOffPolicy()**](TimeOffApi.md#unassignEmployeeTimeOffPolicy) | **DELETE** /api/v1/employees/{employeeId}/time-off/policies/{assignmentId} | Unassign Employee Time Off Policy |
| [**updateEmployeeTimeOffPolicyAssignment()**](TimeOffApi.md#updateEmployeeTimeOffPolicyAssignment) | **PATCH** /api/v1/employees/{employeeId}/time-off/policies/{assignmentId} | Update Employee Time Off Policy Assignment |
| [**updateTimeOffCategory()**](TimeOffApi.md#updateTimeOffCategory) | **PATCH** /api/v1/time-off/categories/{id} | Update Time Off Category |
| [**updateTimeOffPolicy()**](TimeOffApi.md#updateTimeOffPolicy) | **PATCH** /api/v1/time-off/policies/{id} | Update Time Off Policy |
| [**updateTimeOffRequest()**](TimeOffApi.md#updateTimeOffRequest) | **PATCH** /api/v1/time-off/requests/{id} | Update Time Off Request |
| [**updateTimeOffRequestStatus()**](TimeOffApi.md#updateTimeOffRequestStatus) | **PUT** /api/v1/time_off/requests/{requestId}/status | Update Time Off Request Status |


## `adjustTimeOffBalance()`

```php
adjustTimeOffBalance($employee_id, $adjust_time_off_balance)
```

Adjust Time Off Balance

Creates a balance adjustment for an employee's time off type. The adjustment is recorded as an override history item. Cannot adjust balances for discretionary (unlimited) time off types.  OAuth Scopes: time_off.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The internal employee ID.
$adjust_time_off_balance = new \BhrSdk\Model\AdjustTimeOffBalance(); // \BhrSdk\Model\AdjustTimeOffBalance

try {
    $apiInstance->adjustTimeOffBalance($employee_id, $adjust_time_off_balance);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->adjustTimeOffBalance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The internal employee ID. | |
| **adjust_time_off_balance** | [**\BhrSdk\Model\AdjustTimeOffBalance**](../Model/AdjustTimeOffBalance.md)|  | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignEmployeeTimeOffPolicy()`

```php
assignEmployeeTimeOffPolicy($employee_id, $employee_time_off_create_policy_assignment_v1): \BhrSdk\Model\EmployeeTimeOffPolicyAssignmentWithSupersededV1
```

Assign Employee Time Off Policy

Assigns a time off policy to an employee, effective from `effectiveDate`. An employee holds at most one assignment per time off category at any point in time, and this call keeps that true rather than refusing: an assignment in the same category that is in force on `effectiveDate` is end-dated to the day before, and any assignment in that category starting on or after `effectiveDate`, scheduled or already in effect, is archived: it is no longer in effect for any date and is kept as history. Neither is an error: both changed assignments are returned in the response's `supersededAssignments`, the end-dated one with its new `endDate` and status `ACTIVE`, the archived ones with status `ARCHIVED`. A subsequent `GET` of the employee's policies shows the end-dated assignment; archived assignments are not listed anywhere else, so this response is the one place a caller sees them. The one conflict is assigning the policy the employee already holds with the same `effectiveDate`, which would change nothing and returns `409`; that applies to any active assignment on that policy and date, scheduled or already ended, not only the one in force today. `effectiveDate` is required for every policy type and must not precede the employee's hire date. `endDate` is not accepted: new assignments are always open ended, and are ended later by unassigning or by a successor assignment. Accruals for the category are recalculated from the effective date.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The employee ID.
$employee_time_off_create_policy_assignment_v1 = new \BhrSdk\Model\EmployeeTimeOffCreatePolicyAssignmentV1(); // \BhrSdk\Model\EmployeeTimeOffCreatePolicyAssignmentV1

try {
    $result = $apiInstance->assignEmployeeTimeOffPolicy($employee_id, $employee_time_off_create_policy_assignment_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->assignEmployeeTimeOffPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The employee ID. | |
| **employee_time_off_create_policy_assignment_v1** | [**\BhrSdk\Model\EmployeeTimeOffCreatePolicyAssignmentV1**](../Model/EmployeeTimeOffCreatePolicyAssignmentV1.md)|  | |

### Return type

[**\BhrSdk\Model\EmployeeTimeOffPolicyAssignmentWithSupersededV1**](../Model/EmployeeTimeOffPolicyAssignmentWithSupersededV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignTimeOffPoliciesV1()`

```php
assignTimeOffPoliciesV1($employee_id, $assign_time_off_policies_v1_request_inner): \BhrSdk\Model\AssignedTimeOffPolicy[]
```

Assign Time Off Policies (v1)

Deprecated. Use **Assign Time Off Policies (v1.1)** instead (`assign-time-off-policies-v1_1`). Assigns time off policies to an employee with accruals starting on the specified date. A null start date removes the existing assignment. On success, returns the current list of assigned policies.  OAuth Scopes: time_off.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The internal employee ID of the employee whose time off policies are being assigned.
$assign_time_off_policies_v1_request_inner = array(new \BhrSdk\Model\AssignTimeOffPoliciesV1RequestInner()); // \BhrSdk\Model\AssignTimeOffPoliciesV1RequestInner[]

try {
    $result = $apiInstance->assignTimeOffPoliciesV1($employee_id, $assign_time_off_policies_v1_request_inner);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->assignTimeOffPoliciesV1: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The internal employee ID of the employee whose time off policies are being assigned. | |
| **assign_time_off_policies_v1_request_inner** | [**\BhrSdk\Model\AssignTimeOffPoliciesV1RequestInner[]**](../Model/AssignTimeOffPoliciesV1RequestInner.md)|  | |

### Return type

[**\BhrSdk\Model\AssignedTimeOffPolicy[]**](../Model/AssignedTimeOffPolicy.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `assignTimeOffPoliciesV11()`

```php
assignTimeOffPoliciesV11($employee_id, $assign_time_off_policies_v1_request_inner): \BhrSdk\Model\AssignedTimeOffPolicyV11[]
```

Assign Time Off Policies (v1.1)

Assigns time off policies to an employee with accruals starting on the specified date. On success, returns the current list of assigned policies including manual and unlimited policy types.  OAuth Scopes: time_off.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The internal employee ID of the employee whose time off policies are being assigned.
$assign_time_off_policies_v1_request_inner = array(new \BhrSdk\Model\AssignTimeOffPoliciesV1RequestInner()); // \BhrSdk\Model\AssignTimeOffPoliciesV1RequestInner[]

try {
    $result = $apiInstance->assignTimeOffPoliciesV11($employee_id, $assign_time_off_policies_v1_request_inner);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->assignTimeOffPoliciesV11: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The internal employee ID of the employee whose time off policies are being assigned. | |
| **assign_time_off_policies_v1_request_inner** | [**\BhrSdk\Model\AssignTimeOffPoliciesV1RequestInner[]**](../Model/AssignTimeOffPoliciesV1RequestInner.md)|  | |

### Return type

[**\BhrSdk\Model\AssignedTimeOffPolicyV11[]**](../Model/AssignedTimeOffPolicyV11.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `bulkUnassignEmployeeTimeOffPolicies()`

```php
bulkUnassignEmployeeTimeOffPolicies($employee_time_off_bulk_unassign_policy_assignment_v1, $atomic): \BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentsResponseV1
```

Bulk Unassign Employee Time Off Policies

Unassigns up to 100 time off policy assignments, across one or more employees, in one synchronous call. Use this to unassign several assignments at once. For a single assignment, use Unassign Employee Time Off Policy (`unassign-employee-time-off-policy`) instead. Each record behaves as `unassign-employee-time-off-policy` does: the assignment stops being current as of today in the company's time zone, or as of its own effective date when that is later; nothing is deleted, and historical balances and time off requests are kept.  Take each `assignmentId` and internal employee ID from the `id` and `employeeId` of List Employee Time Off Policies (`list-employee-time-off-policies`). Do not use Employee # (`employeeNumber`); it may target a different employee.  An `assignmentId` that is unknown, belongs to a different employee, or is no longer the employee's current assignment for its policy succeeds and changes nothing. Every record is checked before anything is written, then every record that passed is unassigned in one transaction. A record fails with the status and code the single unassign returns for it: `404` when the employee does not exist, `403` when the authenticated user may not manage that employee's policy assignments or edit the category of an accruing policy, and `422` when it would remove a contractor from the Time Off Notice policy. Permission failures are reported per record, never as a request-level `403`.  Returns `200` when every record succeeded, `207` when some failed and the rest were unassigned, and `422` when nothing was unassigned. With `atomic=true`, one failed record aborts the batch; only the failed records appear in `errors`, so `totalProcessed` plus `failed` can be less than `totalRequested`.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_time_off_bulk_unassign_policy_assignment_v1 = array(new \BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentV1()); // \BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentV1[]
$atomic = false; // bool | When true, one failed record means nothing is unassigned and the response is `422`. When false, the records that pass are unassigned and the failures are reported per record. Accepted values: true/false, 1/0, yes/no, on/off.

try {
    $result = $apiInstance->bulkUnassignEmployeeTimeOffPolicies($employee_time_off_bulk_unassign_policy_assignment_v1, $atomic);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->bulkUnassignEmployeeTimeOffPolicies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_time_off_bulk_unassign_policy_assignment_v1** | [**\BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentV1[]**](../Model/EmployeeTimeOffBulkUnassignPolicyAssignmentV1.md)|  | |
| **atomic** | **bool**| When true, one failed record means nothing is unassigned and the response is &#x60;422&#x60;. When false, the records that pass are unassigned and the failures are reported per record. Accepted values: true/false, 1/0, yes/no, on/off. | [optional] [default to false] |

### Return type

[**\BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentsResponseV1**](../Model/EmployeeTimeOffBulkUnassignPolicyAssignmentsResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffCategory()`

```php
createTimeOffCategory($time_off_create_category_v1): \BhrSdk\Model\TimeOffCategoryV1
```

Create Time Off Category

Creates a time off category. Category names are unique among all of the company's categories, including disabled and deleted ones; a name collision returns a 409 that identifies the conflicting category so the caller can resolve it (for example by choosing a different name).  OAuth Scopes: time_off:categories.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$time_off_create_category_v1 = new \BhrSdk\Model\TimeOffCreateCategoryV1(); // \BhrSdk\Model\TimeOffCreateCategoryV1

try {
    $result = $apiInstance->createTimeOffCategory($time_off_create_category_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffCategory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **time_off_create_category_v1** | [**\BhrSdk\Model\TimeOffCreateCategoryV1**](../Model/TimeOffCreateCategoryV1.md)|  | |

### Return type

[**\BhrSdk\Model\TimeOffCategoryV1**](../Model/TimeOffCategoryV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffHistory()`

```php
createTimeOffHistory($employee_id, $time_off_history)
```

Create Time Off History Item

Creates a time off history item for an employee. For `used` type entries, a `timeOffRequestId` referencing an approved request is required. For `override` (balance adjustment) entries via the /history path, provide the `amount` and `timeOffTypeId` directly. The `eventType` defaults based on the URI path when omitted.  OAuth Scopes: time_off.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The internal employee ID.
$time_off_history = new \BhrSdk\Model\TimeOffHistory(); // \BhrSdk\Model\TimeOffHistory

try {
    $apiInstance->createTimeOffHistory($employee_id, $time_off_history);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The internal employee ID. | |
| **time_off_history** | [**\BhrSdk\Model\TimeOffHistory**](../Model/TimeOffHistory.md)|  | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffPolicy()`

```php
createTimeOffPolicy($time_off_create_policy_v1): \BhrSdk\Model\TimeOffPolicyV1
```

Create Time Off Policy

Creates a time off policy. Accruing policies include an inlined initial version with milestones; unlimited and manual policies have no version.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$time_off_create_policy_v1 = new \BhrSdk\Model\TimeOffCreatePolicyV1(); // \BhrSdk\Model\TimeOffCreatePolicyV1

try {
    $result = $apiInstance->createTimeOffPolicy($time_off_create_policy_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **time_off_create_policy_v1** | [**\BhrSdk\Model\TimeOffCreatePolicyV1**](../Model/TimeOffCreatePolicyV1.md)|  | |

### Return type

[**\BhrSdk\Model\TimeOffPolicyV1**](../Model/TimeOffPolicyV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffRequest()`

```php
createTimeOffRequest($employee_id, $time_off_request): \BhrSdk\Model\CreatedTimeOffRequest
```

Create Time Off Request

Creates a time off request for an employee. The request can be submitted with a status of `approved`, `denied`, or `requested`. Submitting `approved` or `denied` is only honored when the caller is an owner/admin or has view/edit access to the time off type field for the target employee; other callers receive 403. When honored, these statuses record the request directly and suppress approval notifications. Supplying a `previousRequest` ID performs a destructive supersede: the prior request's status is set to `superceded`, all approvals on its workflow are removed and the workflow is marked deleted, and any home-page notifications tied to that workflow are deleted. Accepts both JSON and XML request bodies.  OAuth Scopes: private.mobile, time_off.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 'employee_id_example'; // string | The internal employee ID of the employee for whom to create the time off request.
$time_off_request = new \BhrSdk\Model\TimeOffRequest(); // \BhrSdk\Model\TimeOffRequest

try {
    $result = $apiInstance->createTimeOffRequest($employee_id, $time_off_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffRequest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **string**| The internal employee ID of the employee for whom to create the time off request. | |
| **time_off_request** | [**\BhrSdk\Model\TimeOffRequest**](../Model/TimeOffRequest.md)|  | |

### Return type

[**\BhrSdk\Model\CreatedTimeOffRequest**](../Model/CreatedTimeOffRequest.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffRequestApproval()`

```php
createTimeOffRequestApproval($id, $return_actions, $time_off_create_approval_v1): \BhrSdk\Model\TimeOffRequestV1
```

Approve Time Off Request

Approves a time off request. Completes the caller's step in the approval chain, or every remaining step when `bypass` is true. Returns the updated time off request, which remains in REQUESTED status when further approvals are still outstanding.  OAuth Scopes: time_off:requests.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.
$time_off_create_approval_v1 = new \BhrSdk\Model\TimeOffCreateApprovalV1(); // \BhrSdk\Model\TimeOffCreateApprovalV1

try {
    $result = $apiInstance->createTimeOffRequestApproval($id, $return_actions, $time_off_create_approval_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffRequestApproval: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |
| **time_off_create_approval_v1** | [**\BhrSdk\Model\TimeOffCreateApprovalV1**](../Model/TimeOffCreateApprovalV1.md)|  | [optional] |

### Return type

[**\BhrSdk\Model\TimeOffRequestV1**](../Model/TimeOffRequestV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffRequestCancellation()`

```php
createTimeOffRequestCancellation($id, $return_actions): \BhrSdk\Model\TimeOffRequestV1
```

Cancel Time Off Request

Cancels a time off request. Available to the employee who requested the time off and to anyone with authority to manage it. A request can be canceled while it is REQUESTED, and after approval only while it has not started yet. Takes no request body.  OAuth Scopes: time_off:requests.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.

try {
    $result = $apiInstance->createTimeOffRequestCancellation($id, $return_actions);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffRequestCancellation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |

### Return type

[**\BhrSdk\Model\TimeOffRequestV1**](../Model/TimeOffRequestV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffRequestComment()`

```php
createTimeOffRequestComment($id, $time_off_create_request_comment_v1): \BhrSdk\Model\TimeOffRequestCommentV1
```

Create Time Off Request Comment

Adds a comment to a time off request.  OAuth Scopes: time_off:requests.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.
$time_off_create_request_comment_v1 = new \BhrSdk\Model\TimeOffCreateRequestCommentV1(); // \BhrSdk\Model\TimeOffCreateRequestCommentV1

try {
    $result = $apiInstance->createTimeOffRequestComment($id, $time_off_create_request_comment_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffRequestComment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |
| **time_off_create_request_comment_v1** | [**\BhrSdk\Model\TimeOffCreateRequestCommentV1**](../Model/TimeOffCreateRequestCommentV1.md)|  | |

### Return type

[**\BhrSdk\Model\TimeOffRequestCommentV1**](../Model/TimeOffRequestCommentV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffRequestDenial()`

```php
createTimeOffRequestDenial($id, $return_actions, $time_off_create_denial_v1): \BhrSdk\Model\TimeOffRequestV1
```

Deny Time Off Request

Denies a time off request. A single denial is final: it completes the caller's step and discards any remaining steps in the approval chain, so the returned time off request is always in DENIED status.  OAuth Scopes: time_off:requests.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.
$time_off_create_denial_v1 = new \BhrSdk\Model\TimeOffCreateDenialV1(); // \BhrSdk\Model\TimeOffCreateDenialV1

try {
    $result = $apiInstance->createTimeOffRequestDenial($id, $return_actions, $time_off_create_denial_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffRequestDenial: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |
| **time_off_create_denial_v1** | [**\BhrSdk\Model\TimeOffCreateDenialV1**](../Model/TimeOffCreateDenialV1.md)|  | [optional] |

### Return type

[**\BhrSdk\Model\TimeOffRequestV1**](../Model/TimeOffRequestV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createTimeOffRequestV1()`

```php
createTimeOffRequestV1($time_off_create_request_v1, $return_actions): \BhrSdk\Model\TimeOffRequestV1
```

Create Time Off Request

Creates a time off request on behalf of an employee. The request is created with status REQUESTED and enters the approval workflow.  OAuth Scopes: time_off:requests.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$time_off_create_request_v1 = new \BhrSdk\Model\TimeOffCreateRequestV1(); // \BhrSdk\Model\TimeOffCreateRequestV1
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.

try {
    $result = $apiInstance->createTimeOffRequestV1($time_off_create_request_v1, $return_actions);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->createTimeOffRequestV1: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **time_off_create_request_v1** | [**\BhrSdk\Model\TimeOffCreateRequestV1**](../Model/TimeOffCreateRequestV1.md)|  | |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |

### Return type

[**\BhrSdk\Model\TimeOffRequestV1**](../Model/TimeOffRequestV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteTimeOffCategory()`

```php
deleteTimeOffCategory($id)
```

Delete Time Off Category

Soft deletes a time off category and retires everything under it: every active policy on the category is unassigned from its employees and soft deleted with it. Historical balances and time off requests are preserved, and the category is removed from payroll. There is no gate on active assignments, so one call retires the whole tree. Deleting is idempotent, so an id that does not exist or is already deleted also returns 204.  OAuth Scopes: time_off:categories.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off category ID.

try {
    $apiInstance->deleteTimeOffCategory($id);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->deleteTimeOffCategory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off category ID. | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteTimeOffPolicy()`

```php
deleteTimeOffPolicy($id)
```

Delete Time Off Policy

Soft-deletes a time off policy. Every employee currently assigned to the policy is unassigned first and their assignment rows are archived, so a single call replaces what an admin does by hand; there is no conflict response for a policy that still has assignments. Historical balances and time off requests tied to the policy are retained; the policy simply stops appearing in policy lists and can no longer be assigned. The operation is idempotent: an id that has already been deleted, and an id no policy has ever carried, both return 204 rather than 404.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off policy ID.

try {
    $apiInstance->deleteTimeOffPolicy($id);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->deleteTimeOffPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off policy ID. | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTimeOffBalance()`

```php
getTimeOffBalance($employee_id, $accept_header_parameter, $end, $precision): \BhrSdk\Model\TimeOffBalanceEntry[]
```

Get Time Off Balance

Returns time off balances for an employee across all assigned categories as of a given date. Each category's balance is calculated by summing all historical balance events (accruals, manual adjustments, used time off, and carry-over events) plus any future accruals and adjustments up to the specified date. To get current balances, pass today's date; to project future balances, pass a future date. Response defaults to XML unless Accept: application/json is provided.  **This endpoint does not accept the `0` self sentinel.** Unlike Get Employee (`get-employee`), passing `0` as `employeeId` returns `404` with an empty body and the header `x-bamboohr-error-message: Employee not found`. To read the authenticated caller's own balances, first resolve their internal employee ID with `get-employee` using the id `0`, then call this endpoint with that ID.  **Permissions.** Access is gated on the same Time Off tab view permission the web application uses. That permission is configured per access level and is **not** implied by the reporting structure: being an employee's manager does not by itself grant it, and a manager may receive `403` for their own direct reports. A caller without permission for the target employee receives an explicit `403` rather than an empty success, so the two cases are distinguishable: a `403` means access was denied, while an empty array with `200` means the employee has no assigned policies among the time off types this caller can view. Do not read a `403` as the employee having no time off, and do not read an empty array as a permission problem.  Because the categories returned are limited to the time off types the caller can view for that employee, two callers can legitimately receive different subsets for the same person. Treat the returned set as what this caller may see, not as the employee's complete policy list. `list-employee-time-off-policies-v1_1` is the companion endpoint for the underlying assignments and is gated on the same permission.  A category returning `0.00` is not an error and does not necessarily mean the time cannot be requested. Discretionary policies (for example Bereavement or FMLA) are granted as needed rather than accrued, so they normally report a zero balance while still being available to request. Use `policyType` to distinguish `accruing` from `discretionary` before characterizing a zero.  OAuth Scopes: private.mobile, time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 'employee_id_example'; // string | The internal employee ID of the employee whose time off balances are returned.
$accept_header_parameter = 'accept_header_parameter_example'; // string | This endpoint can produce either JSON or XML.
$end = 2026-12-31; // \DateTime | The date to calculate the time off balance as of, in YYYY-MM-DD format. Defaults to company today if not provided. Example: use a future date to project balance.
$precision = 2; // int | Number of decimal places for balance and usedYearToDate values. Minimum 0, maximum 4. Defaults to 2.

try {
    $result = $apiInstance->getTimeOffBalance($employee_id, $accept_header_parameter, $end, $precision);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->getTimeOffBalance: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **string**| The internal employee ID of the employee whose time off balances are returned. | |
| **accept_header_parameter** | **string**| This endpoint can produce either JSON or XML. | [optional] |
| **end** | **\DateTime**| The date to calculate the time off balance as of, in YYYY-MM-DD format. Defaults to company today if not provided. Example: use a future date to project balance. | [optional] |
| **precision** | **int**| Number of decimal places for balance and usedYearToDate values. Minimum 0, maximum 4. Defaults to 2. | [optional] [default to 2] |

### Return type

[**\BhrSdk\Model\TimeOffBalanceEntry[]**](../Model/TimeOffBalanceEntry.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTimeOffCategory()`

```php
getTimeOffCategory($id): \BhrSdk\Model\TimeOffCategoryV1
```

Get Time Off Category

Retrieves a single time off category by its ID. Disabled categories are returned with `enabled` set to false; soft-deleted categories are treated as non-existent.  OAuth Scopes: time_off:categories

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off category ID.

try {
    $result = $apiInstance->getTimeOffCategory($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->getTimeOffCategory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off category ID. | |

### Return type

[**\BhrSdk\Model\TimeOffCategoryV1**](../Model/TimeOffCategoryV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTimeOffPolicy()`

```php
getTimeOffPolicy($id): \BhrSdk\Model\TimeOffPolicyV1
```

Get Time Off Policy

Retrieves a single time off policy by its ID. Accruing policies include their currently effective version with milestones inlined.  OAuth Scopes: time_off:policies

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off policy ID.

try {
    $result = $apiInstance->getTimeOffPolicy($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->getTimeOffPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off policy ID. | |

### Return type

[**\BhrSdk\Model\TimeOffPolicyV1**](../Model/TimeOffPolicyV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getTimeOffRequest()`

```php
getTimeOffRequest($id, $return_actions): \BhrSdk\Model\TimeOffRequestV1
```

Get Time Off Request

Retrieves a single time off request by its ID.  OAuth Scopes: time_off:requests

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.

try {
    $result = $apiInstance->getTimeOffRequest($id, $return_actions);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->getTimeOffRequest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |

### Return type

[**\BhrSdk\Model\TimeOffRequestV1**](../Model/TimeOffRequestV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEmployeeTimeOffPolicies()`

```php
listEmployeeTimeOffPolicies($employee_id, $filter, $page, $page_size): \BhrSdk\Model\EmployeeTimeOffPolicyAssignmentListResponseV1
```

List Employee Time Off Policies

Lists the time off policies assigned to an employee, with support for filtering and pagination. Ordered by effective date descending, so the most recent assignment is first. Only active assignments are returned; the archived and superceded rows the server keeps to track reassignment history are not surfaced. An active assignment may carry a past `endDate`: it remained in force up to that date and still contributes to historical accrual.  OAuth Scopes: time_off:policies

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The employee ID.
$filter = 'filter_example'; // string | OData filter expression applied to the employee's policy assignments. Supported operators: `eq` (equals, use `eq null` to match NULL), `ne` (not equals, use `ne null` to match NOT NULL), `lt` (less than), `le` (less than or equal), `gt` (greater than), `ge` (greater than or equal), `in` (value in list), `and` (combine clauses). Not supported: `or`, `not`, parenthesized grouping. Filterable fields: `policyId`, `categoryId`. Examples: `policyId eq 15`, `categoryId in (62, 64)`, `categoryId eq 64 and policyId eq 15`.
$page = 1; // int | The page number to retrieve. Rejected when the resulting offset would exceed the largest supported integer.
$page_size = 50; // int | The number of items to return per page.

try {
    $result = $apiInstance->listEmployeeTimeOffPolicies($employee_id, $filter, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listEmployeeTimeOffPolicies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The employee ID. | |
| **filter** | **string**| OData filter expression applied to the employee&#39;s policy assignments. Supported operators: &#x60;eq&#x60; (equals, use &#x60;eq null&#x60; to match NULL), &#x60;ne&#x60; (not equals, use &#x60;ne null&#x60; to match NOT NULL), &#x60;lt&#x60; (less than), &#x60;le&#x60; (less than or equal), &#x60;gt&#x60; (greater than), &#x60;ge&#x60; (greater than or equal), &#x60;in&#x60; (value in list), &#x60;and&#x60; (combine clauses). Not supported: &#x60;or&#x60;, &#x60;not&#x60;, parenthesized grouping. Filterable fields: &#x60;policyId&#x60;, &#x60;categoryId&#x60;. Examples: &#x60;policyId eq 15&#x60;, &#x60;categoryId in (62, 64)&#x60;, &#x60;categoryId eq 64 and policyId eq 15&#x60;. | [optional] |
| **page** | **int**| The page number to retrieve. Rejected when the resulting offset would exceed the largest supported integer. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to return per page. | [optional] [default to 50] |

### Return type

[**\BhrSdk\Model\EmployeeTimeOffPolicyAssignmentListResponseV1**](../Model/EmployeeTimeOffPolicyAssignmentListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEmployeeTimeOffPoliciesV1()`

```php
listEmployeeTimeOffPoliciesV1($employee_id): \BhrSdk\Model\EmployeeTimeOffPolicyAssignment[]
```

List Employee Time Off Policies (v1)

Deprecated. Use **List Employee Time Off Policies (v1.1)** instead (`list-employee-time-off-policies-v1_1`). Returns the time off policies currently assigned to the specified employee, including policy ID, time off type, and accrual start date.  OAuth Scopes: time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 'employee_id_example'; // string | The internal employee ID.

try {
    $result = $apiInstance->listEmployeeTimeOffPoliciesV1($employee_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listEmployeeTimeOffPoliciesV1: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **string**| The internal employee ID. | |

### Return type

[**\BhrSdk\Model\EmployeeTimeOffPolicyAssignment[]**](../Model/EmployeeTimeOffPolicyAssignment.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEmployeeTimeOffPoliciesV11()`

```php
listEmployeeTimeOffPoliciesV11($employee_id): \BhrSdk\Model\EmployeeTimeOffPolicyAssignmentV11[]
```

List Employee Time Off Policies (v1.1)

Returns the time off policies currently assigned to a specific employee, as a list of `{timeOffPolicyId, timeOffTypeId, accrualStartDate}` records. Use this to find which policy governs each time off type for this employee and when their accruals began. This is the per-employee assignment view; use `list-time-off-policies` for the company-wide policy catalog. Includes all policy types (accruing, manual, and unlimited); the v1 form of this endpoint excluded manual and unlimited types — v1.1 includes them.  OAuth Scopes: time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 'employee_id_example'; // string | The internal employee ID.

try {
    $result = $apiInstance->listEmployeeTimeOffPoliciesV11($employee_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listEmployeeTimeOffPoliciesV11: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **string**| The internal employee ID. | |

### Return type

[**\BhrSdk\Model\EmployeeTimeOffPolicyAssignmentV11[]**](../Model/EmployeeTimeOffPolicyAssignmentV11.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffPolicies()`

```php
listTimeOffPolicies($accept_header_parameter): \BhrSdk\Model\TimeOffPolicy[]
```

List Time Off Policies

Returns all non-deleted time off policies for the company, sorted alphabetically by name. Only includes policies whose time off type has not been deleted.  OAuth Scopes: time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$accept_header_parameter = 'accept_header_parameter_example'; // string | This endpoint can produce either JSON or XML.

try {
    $result = $apiInstance->listTimeOffPolicies($accept_header_parameter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffPolicies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **accept_header_parameter** | **string**| This endpoint can produce either JSON or XML. | [optional] |

### Return type

[**\BhrSdk\Model\TimeOffPolicy[]**](../Model/TimeOffPolicy.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffPoliciesV1()`

```php
listTimeOffPoliciesV1($filter, $order_by, $page, $page_size): \BhrSdk\Model\TimeOffPolicyListResponseV1
```

List Time Off Policies

Lists time off policies, with support for filtering, sorting, and pagination. Each accruing policy includes its currently effective version with milestones inlined.  OAuth Scopes: time_off:policies

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = 'filter_example'; // string | OData filter expression applied to time off policies. Supported operators: `eq` (equals, use `eq null` to match NULL), `ne` (not equals, use `ne null` to match NOT NULL), `lt` (less than), `le` (less than or equal), `gt` (greater than), `ge` (greater than or equal), `in` (value in list), `and` (combine clauses). Not supported: `or`, `not`, parenthesized grouping. Filterable fields: `id`, `name`, `categoryId`, `type`, `createdAt`, `updatedAt`. Examples: `type eq 'ACCRUING'`, `categoryId in (22, 23)`, `type eq 'ACCRUING' and name eq 'Standard Vacation'`.
$order_by = 'order_by_example'; // string | Sort the results by a property and direction, e.g. `name asc`. Sortable fields: `id`, `name`, `categoryId`, `type`, `createdAt`, `updatedAt`.
$page = 1; // int | The page number to retrieve.
$page_size = 50; // int | The number of items to return per page.

try {
    $result = $apiInstance->listTimeOffPoliciesV1($filter, $order_by, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffPoliciesV1: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData filter expression applied to time off policies. Supported operators: &#x60;eq&#x60; (equals, use &#x60;eq null&#x60; to match NULL), &#x60;ne&#x60; (not equals, use &#x60;ne null&#x60; to match NOT NULL), &#x60;lt&#x60; (less than), &#x60;le&#x60; (less than or equal), &#x60;gt&#x60; (greater than), &#x60;ge&#x60; (greater than or equal), &#x60;in&#x60; (value in list), &#x60;and&#x60; (combine clauses). Not supported: &#x60;or&#x60;, &#x60;not&#x60;, parenthesized grouping. Filterable fields: &#x60;id&#x60;, &#x60;name&#x60;, &#x60;categoryId&#x60;, &#x60;type&#x60;, &#x60;createdAt&#x60;, &#x60;updatedAt&#x60;. Examples: &#x60;type eq &#39;ACCRUING&#39;&#x60;, &#x60;categoryId in (22, 23)&#x60;, &#x60;type eq &#39;ACCRUING&#39; and name eq &#39;Standard Vacation&#39;&#x60;. | [optional] |
| **order_by** | **string**| Sort the results by a property and direction, e.g. &#x60;name asc&#x60;. Sortable fields: &#x60;id&#x60;, &#x60;name&#x60;, &#x60;categoryId&#x60;, &#x60;type&#x60;, &#x60;createdAt&#x60;, &#x60;updatedAt&#x60;. | [optional] |
| **page** | **int**| The page number to retrieve. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to return per page. | [optional] [default to 50] |

### Return type

[**\BhrSdk\Model\TimeOffPolicyListResponseV1**](../Model/TimeOffPolicyListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffPolicyVersions()`

```php
listTimeOffPolicyVersions($id, $filter, $page, $page_size): \BhrSdk\Model\TimeOffPolicyVersionListResponseV1
```

List Time Off Policy Versions

Lists a time off policy's rate-table versions, with each version's milestones inlined. Ordered by effective date descending, most recent first, with a secondary ordering by version id so paging stays stable when two versions share an effective date. Both currently effective and superseded (archived) versions are returned; versions the server discarded when a schedule was re-saved are not. Unlimited and manual policies have no accrual schedule, so they return an empty list.  OAuth Scopes: time_off:policies

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off policy ID.
$filter = 'filter_example'; // string | OData filter expression applied to the policy's versions. Supported operators: `eq` (equals, use `eq null` to match NULL), `ne` (not equals, use `ne null` to match NOT NULL), `lt` (less than), `le` (less than or equal), `gt` (greater than), `ge` (greater than or equal), `in` (value in list), `and` (combine clauses). Not supported: `or`, `not`, parenthesized grouping. Filterable fields: `versionId` (matches the version `id`), `effectiveDate`, `status`. Examples: `status eq 'ARCHIVED'`, `effectiveDate ge '2026-01-01'`, `versionId in (10, 11)`. Note that a version with no effective date stores a zero date rather than NULL, so `effectiveDate eq null` never matches.
$page = 1; // int | The page number to retrieve. Rejected when the resulting offset would exceed the largest supported integer.
$page_size = 50; // int | The number of items to return per page.

try {
    $result = $apiInstance->listTimeOffPolicyVersions($id, $filter, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffPolicyVersions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off policy ID. | |
| **filter** | **string**| OData filter expression applied to the policy&#39;s versions. Supported operators: &#x60;eq&#x60; (equals, use &#x60;eq null&#x60; to match NULL), &#x60;ne&#x60; (not equals, use &#x60;ne null&#x60; to match NOT NULL), &#x60;lt&#x60; (less than), &#x60;le&#x60; (less than or equal), &#x60;gt&#x60; (greater than), &#x60;ge&#x60; (greater than or equal), &#x60;in&#x60; (value in list), &#x60;and&#x60; (combine clauses). Not supported: &#x60;or&#x60;, &#x60;not&#x60;, parenthesized grouping. Filterable fields: &#x60;versionId&#x60; (matches the version &#x60;id&#x60;), &#x60;effectiveDate&#x60;, &#x60;status&#x60;. Examples: &#x60;status eq &#39;ARCHIVED&#39;&#x60;, &#x60;effectiveDate ge &#39;2026-01-01&#39;&#x60;, &#x60;versionId in (10, 11)&#x60;. Note that a version with no effective date stores a zero date rather than NULL, so &#x60;effectiveDate eq null&#x60; never matches. | [optional] |
| **page** | **int**| The page number to retrieve. Rejected when the resulting offset would exceed the largest supported integer. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to return per page. | [optional] [default to 50] |

### Return type

[**\BhrSdk\Model\TimeOffPolicyVersionListResponseV1**](../Model/TimeOffPolicyVersionListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffRequestComments()`

```php
listTimeOffRequestComments($id): \BhrSdk\Model\TimeOffRequestCommentListResponseV1
```

List Time Off Request Comments

Lists the comments on a time off request.  OAuth Scopes: time_off:requests

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.

try {
    $result = $apiInstance->listTimeOffRequestComments($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffRequestComments: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |

### Return type

[**\BhrSdk\Model\TimeOffRequestCommentListResponseV1**](../Model/TimeOffRequestCommentListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffRequests()`

```php
listTimeOffRequests($accept_header_parameter, $id, $action, $employee_id, $start, $end, $updated_since, $type, $status, $exclude_note): \BhrSdk\Model\TimeOffRequest1[]
```

List Time Off Requests

Returns time off requests whose date range overlaps the `start`/`end` window, requests whose `updated` timestamp is on or after `updatedSince`, or, when all three are supplied, requests matching either one. Supply `start` and `end` together (YYYY-MM-DD), `updatedSince`, or all three. The date search is inclusive: requests whose date range overlaps the query window are returned. Results can be further filtered by status, employee, time off type, or limited to requests the caller can approve.  **Do not pass `employeeId=0` expecting the caller's own requests.** Unlike Get Employee (`get-employee`), the `0` self sentinel is not supported here and returns an empty array with HTTP `200` rather than an error, which is easily misread as the caller having no requests. Use `action=myRequests` for the authenticated caller's own requests, or resolve their internal employee ID with `get-employee` using the id `0` and pass that value.  **An empty result does not mean the employee has no requests.** A caller who lacks permission to view another employee's time off receives an empty array with HTTP `200`, indistinguishable from an employee with no requests in the window. Before concluding that someone has no time off requests, confirm that the window is wide enough and that the caller can actually view that employee. This endpoint and Get Time Off Balance (`get-time-off-balance`) are gated independently, so neither one's outcome predicts the other's. A caller can receive `403` from the balance endpoint for an employee while still receiving that same employee's requests here, which has been observed for a manager viewing a direct report. Do not infer access to one endpoint from access to the other, and do not treat a result from one as evidence about the other.  OAuth Scopes: private.mobile, time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$accept_header_parameter = 'accept_header_parameter_example'; // string | This endpoint can produce either JSON or XML.
$id = 'id_example'; // string | A particular request ID to limit the response to.
$action = 'view'; // string | Limit to requests the caller can `view`, requests they can `approve`, or only their own requests via `myRequests`. Defaults to `view`.
$employee_id = 'employee_id_example'; // string | A particular internal employee ID to limit the response to.
$start = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | The left boundary of the search window, in YYYY-MM-DD format. Required unless `updatedSince` is supplied, and always required together with `end`. Returns any request whose end date falls on or after this date — i.e., requests that are still active at the start of your window. To find all requests overlapping a date range, pass your range start here. Note: this parameter filters on each request's *end* date, not its start date.
$end = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | The right boundary of the search window, in YYYY-MM-DD format. Required unless `updatedSince` is supplied, and always required together with `start`. Returns any request whose start date falls on or before this date — i.e., requests that have begun by the end of your window. To find all requests overlapping a date range, pass your range end here. Note: this parameter filters on each request's *start* date, not its end date.
$updated_since = 2026-01-05T13:45:00Z; // \DateTime | An inclusive lower bound on each request's `updated` timestamp, as an ISO 8601 date-time with a `Z` or numeric offset and no fractional seconds, for example `2026-01-05T13:45:00Z`. URL-encode a `+` offset as `%2B`. Use this to pick up retroactive changes that a `start`/`end` window alone cannot surface. `updated` is set when a request is created and moves when it is approved, denied, canceled, superseded, or edited. Editing a pending request supersedes it with a new request that has a new `id`. Changes to related data do not move `updated`: the employee's name, the time off type's name, icon, or unit, comments, and the caller's permissions. Requests that stop being returned, such as those that are deleted or belong to a deleted employee or time off type, are not reported. Poll with an overlap rather than from the exact last `updated` value, because a change can commit shortly after the time it records. When this parameter is supplied `start` and `end` become optional; when all three are supplied, requests matching either the window or this bound are returned. Results are then ordered by `updated` ascending, then `id` ascending; no ordering is guaranteed otherwise.
$type = 'type_example'; // string | A comma-separated list of time off type IDs to filter by. If omitted, requests of all types are included.
$status = 'status_example'; // string | A comma-separated list of request status values to filter by. Accepted values are approved, denied, superceded, requested, and canceled. If omitted, requests of all statuses are included.
$exclude_note = 'exclude_note_example'; // string | When set to any truthy value, omits the `notes` object from each request in the response.

try {
    $result = $apiInstance->listTimeOffRequests($accept_header_parameter, $id, $action, $employee_id, $start, $end, $updated_since, $type, $status, $exclude_note);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffRequests: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **accept_header_parameter** | **string**| This endpoint can produce either JSON or XML. | [optional] |
| **id** | **string**| A particular request ID to limit the response to. | [optional] |
| **action** | **string**| Limit to requests the caller can &#x60;view&#x60;, requests they can &#x60;approve&#x60;, or only their own requests via &#x60;myRequests&#x60;. Defaults to &#x60;view&#x60;. | [optional] [default to &#39;view&#39;] |
| **employee_id** | **string**| A particular internal employee ID to limit the response to. | [optional] |
| **start** | **\DateTime**| The left boundary of the search window, in YYYY-MM-DD format. Required unless &#x60;updatedSince&#x60; is supplied, and always required together with &#x60;end&#x60;. Returns any request whose end date falls on or after this date — i.e., requests that are still active at the start of your window. To find all requests overlapping a date range, pass your range start here. Note: this parameter filters on each request&#39;s *end* date, not its start date. | [optional] |
| **end** | **\DateTime**| The right boundary of the search window, in YYYY-MM-DD format. Required unless &#x60;updatedSince&#x60; is supplied, and always required together with &#x60;start&#x60;. Returns any request whose start date falls on or before this date — i.e., requests that have begun by the end of your window. To find all requests overlapping a date range, pass your range end here. Note: this parameter filters on each request&#39;s *start* date, not its end date. | [optional] |
| **updated_since** | **\DateTime**| An inclusive lower bound on each request&#39;s &#x60;updated&#x60; timestamp, as an ISO 8601 date-time with a &#x60;Z&#x60; or numeric offset and no fractional seconds, for example &#x60;2026-01-05T13:45:00Z&#x60;. URL-encode a &#x60;+&#x60; offset as &#x60;%2B&#x60;. Use this to pick up retroactive changes that a &#x60;start&#x60;/&#x60;end&#x60; window alone cannot surface. &#x60;updated&#x60; is set when a request is created and moves when it is approved, denied, canceled, superseded, or edited. Editing a pending request supersedes it with a new request that has a new &#x60;id&#x60;. Changes to related data do not move &#x60;updated&#x60;: the employee&#39;s name, the time off type&#39;s name, icon, or unit, comments, and the caller&#39;s permissions. Requests that stop being returned, such as those that are deleted or belong to a deleted employee or time off type, are not reported. Poll with an overlap rather than from the exact last &#x60;updated&#x60; value, because a change can commit shortly after the time it records. When this parameter is supplied &#x60;start&#x60; and &#x60;end&#x60; become optional; when all three are supplied, requests matching either the window or this bound are returned. Results are then ordered by &#x60;updated&#x60; ascending, then &#x60;id&#x60; ascending; no ordering is guaranteed otherwise. | [optional] |
| **type** | **string**| A comma-separated list of time off type IDs to filter by. If omitted, requests of all types are included. | [optional] |
| **status** | **string**| A comma-separated list of request status values to filter by. Accepted values are approved, denied, superceded, requested, and canceled. If omitted, requests of all statuses are included. | [optional] |
| **exclude_note** | **string**| When set to any truthy value, omits the &#x60;notes&#x60; object from each request in the response. | [optional] |

### Return type

[**\BhrSdk\Model\TimeOffRequest1[]**](../Model/TimeOffRequest1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffRequestsV1()`

```php
listTimeOffRequestsV1($filter, $order_by, $page, $page_size, $return_actions): \BhrSdk\Model\TimeOffRequestListResponseV1
```

List Time Off Requests

Lists time off requests, with support for filtering, sorting, and pagination.  OAuth Scopes: time_off:requests

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$filter = 'filter_example'; // string | OData filter expression applied to time off requests. Supported operators: `eq` (equals, use `eq null` to match NULL), `ne` (not equals, use `ne null` to match NOT NULL), `lt` (less than), `le` (less than or equal), `gt` (greater than), `ge` (greater than or equal), `in` (value in list), `and` (combine clauses). Not supported: `or`, `not`, parenthesized grouping. Filterable fields: `id`, `employeeId`, `categoryId`, `startDate`, `endDate`, `amount`, `unit`, `status`, `requestedAt`. `status` accepts the four values of the response enum. A request that a later edit replaced is never returned by this endpoint, so no filter can select one. Examples: `status eq 'approved'`, `employeeId in (614, 615, 616)`, `status eq 'approved' and startDate ge '2026-04-01' and endDate le '2026-05-01'`.
$order_by = 'order_by_example'; // string | Sort the results by a property and direction, e.g. `requestedAt desc`. Defaults to `requestedAt desc`.
$page = 1; // int | The page number to retrieve.
$page_size = 100; // int | The number of items to return per page.
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.

try {
    $result = $apiInstance->listTimeOffRequestsV1($filter, $order_by, $page, $page_size, $return_actions);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffRequestsV1: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **filter** | **string**| OData filter expression applied to time off requests. Supported operators: &#x60;eq&#x60; (equals, use &#x60;eq null&#x60; to match NULL), &#x60;ne&#x60; (not equals, use &#x60;ne null&#x60; to match NOT NULL), &#x60;lt&#x60; (less than), &#x60;le&#x60; (less than or equal), &#x60;gt&#x60; (greater than), &#x60;ge&#x60; (greater than or equal), &#x60;in&#x60; (value in list), &#x60;and&#x60; (combine clauses). Not supported: &#x60;or&#x60;, &#x60;not&#x60;, parenthesized grouping. Filterable fields: &#x60;id&#x60;, &#x60;employeeId&#x60;, &#x60;categoryId&#x60;, &#x60;startDate&#x60;, &#x60;endDate&#x60;, &#x60;amount&#x60;, &#x60;unit&#x60;, &#x60;status&#x60;, &#x60;requestedAt&#x60;. &#x60;status&#x60; accepts the four values of the response enum. A request that a later edit replaced is never returned by this endpoint, so no filter can select one. Examples: &#x60;status eq &#39;approved&#39;&#x60;, &#x60;employeeId in (614, 615, 616)&#x60;, &#x60;status eq &#39;approved&#39; and startDate ge &#39;2026-04-01&#39; and endDate le &#39;2026-05-01&#39;&#x60;. | [optional] |
| **order_by** | **string**| Sort the results by a property and direction, e.g. &#x60;requestedAt desc&#x60;. Defaults to &#x60;requestedAt desc&#x60;. | [optional] |
| **page** | **int**| The page number to retrieve. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to return per page. | [optional] [default to 100] |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |

### Return type

[**\BhrSdk\Model\TimeOffRequestListResponseV1**](../Model/TimeOffRequestListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listTimeOffTypes()`

```php
listTimeOffTypes($accept_header_parameter, $mode): \BhrSdk\Model\TimeOffTypesAndDefaultHours
```

List Time Off Types

Lists the company's active time off types — PTO options, vacation, sick leave, and other time off categories — along with the company's default hours-per-day schedule. Pass `mode=request` to filter to only types the authenticated employee has permission to request. Time off type names are company-configured labels; common terms like \"PTO\" may not appear verbatim and may be expressed as \"Vacation\" or another company-specific name. The returned list is also permission-filtered: an admin caller may see types (e.g., \"Sick\") that a non-admin caller does not, so the set available for a given user depends on the caller's role. If a user's term does not exactly match a returned type name, present the available types as options rather than choosing one heuristically.  OAuth Scopes: private.mobile, time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$accept_header_parameter = 'accept_header_parameter_example'; // string | This endpoint can produce either JSON or XML.
$mode = 'mode_example'; // string | Set to `request` to limit the results to time off types the authenticated employee can request.

try {
    $result = $apiInstance->listTimeOffTypes($accept_header_parameter, $mode);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listTimeOffTypes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **accept_header_parameter** | **string**| This endpoint can produce either JSON or XML. | [optional] |
| **mode** | **string**| Set to &#x60;request&#x60; to limit the results to time off types the authenticated employee can request. | [optional] |

### Return type

[**\BhrSdk\Model\TimeOffTypesAndDefaultHours**](../Model/TimeOffTypesAndDefaultHours.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listWhosOut()`

```php
listWhosOut($accept_header_parameter, $start, $end, $filter): \BhrSdk\Model\WhosOutEntry[]
```

List Who’s Out

Returns a date-sorted list of employees who are out and company holidays for the specified period. Defaults to today through 14 days out when dates are omitted. Results include both `timeOff` entries (employee requests) and `holiday` entries, each identified by `type`. An empty array may mean no one is out, or that no holidays have been configured in the BambooHR company calendar — holidays must be set up there before they appear here. The `filter: off` parameter applies only to employee time-off entries; holidays are independently filtered per-employee based on holiday visibility settings, and that filter is not disabled by `filter: off`.  OAuth Scopes: private.mobile, time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$accept_header_parameter = 'accept_header_parameter_example'; // string | This endpoint can produce either JSON or XML.
$start = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Start date in YYYY-MM-DD format. Defaults to today.
$end = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | End date in YYYY-MM-DD format. Defaults to 14 days after the start date.
$filter = 'filter_example'; // string | Controls the Who's Out calendar filter. By default (parameter omitted), results are limited to the set of employees defined by the authenticated user's saved Who's Out calendar filter (the same filter applied to their in-app Who's Out view). A user with no filter configured sees all employees; a user with a saved filter (e.g. by department, location, division) sees only the configured subset. Set to `off` to ignore the saved filter and return employee time-off entries for everyone — useful for admins or integrations that need the complete company-wide view, or to diagnose whether incomplete results are caused by the saved filter. Note: this parameter applies to employee `timeOff` entries only. `holiday` entries are filtered separately on a per-employee basis (holidays can be configured as visible to specific employees) and that filter is not affected by `filter: off`.

try {
    $result = $apiInstance->listWhosOut($accept_header_parameter, $start, $end, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listWhosOut: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **accept_header_parameter** | **string**| This endpoint can produce either JSON or XML. | [optional] |
| **start** | **\DateTime**| Start date in YYYY-MM-DD format. Defaults to today. | [optional] |
| **end** | **\DateTime**| End date in YYYY-MM-DD format. Defaults to 14 days after the start date. | [optional] |
| **filter** | **string**| Controls the Who&#39;s Out calendar filter. By default (parameter omitted), results are limited to the set of employees defined by the authenticated user&#39;s saved Who&#39;s Out calendar filter (the same filter applied to their in-app Who&#39;s Out view). A user with no filter configured sees all employees; a user with a saved filter (e.g. by department, location, division) sees only the configured subset. Set to &#x60;off&#x60; to ignore the saved filter and return employee time-off entries for everyone — useful for admins or integrations that need the complete company-wide view, or to diagnose whether incomplete results are caused by the saved filter. Note: this parameter applies to employee &#x60;timeOff&#x60; entries only. &#x60;holiday&#x60; entries are filtered separately on a per-employee basis (holidays can be configured as visible to specific employees) and that filter is not affected by &#x60;filter: off&#x60;. | [optional] |

### Return type

[**\BhrSdk\Model\WhosOutEntry[]**](../Model/WhosOutEntry.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`, `application/xml`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listWhosOutV1()`

```php
listWhosOutV1($start, $end, $filter, $direct_reports_only, $include_persons, $page, $page_size): \BhrSdk\Model\WhosOutListResponseV1
```

List Who's Out

Lists approved time off occurrences overlapping the requested date range, scoped to employees the caller can see. Results the caller lacks permission to view are silently excluded. Dates are interpreted in the company timezone. Results are sorted by start date ascending, then id ascending.  OAuth Scopes: time_off

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$start = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive start date (YYYY-MM-DD). Interpreted in the company timezone.
$end = new \DateTime('2013-10-20T19:20:30+01:00'); // \DateTime | Inclusive end date (YYYY-MM-DD). Must be on or after start; the range may not exceed 366 days.
$filter = 'filter_example'; // string | OData filter expression applied to who's out results. Supported operators: `eq` (equals), `in` (value in list), `and` (combine clauses). Filterable fields: `employeeId` (int), `department` (int), `division` (int), `location` (int). Examples: `employeeId eq 42`, `department in (10, 20) and location eq 5`.
$direct_reports_only = false; // bool | When true, restrict to time off for the caller's direct reports. Callers with no direct reports receive an empty result.
$include_persons = false; // bool | When true, embed a persons map of employee display data alongside results.
$page = 1; // int | The page number to retrieve.
$page_size = 100; // int | The number of items to return per page.

try {
    $result = $apiInstance->listWhosOutV1($start, $end, $filter, $direct_reports_only, $include_persons, $page, $page_size);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->listWhosOutV1: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **start** | **\DateTime**| Inclusive start date (YYYY-MM-DD). Interpreted in the company timezone. | |
| **end** | **\DateTime**| Inclusive end date (YYYY-MM-DD). Must be on or after start; the range may not exceed 366 days. | |
| **filter** | **string**| OData filter expression applied to who&#39;s out results. Supported operators: &#x60;eq&#x60; (equals), &#x60;in&#x60; (value in list), &#x60;and&#x60; (combine clauses). Filterable fields: &#x60;employeeId&#x60; (int), &#x60;department&#x60; (int), &#x60;division&#x60; (int), &#x60;location&#x60; (int). Examples: &#x60;employeeId eq 42&#x60;, &#x60;department in (10, 20) and location eq 5&#x60;. | [optional] |
| **direct_reports_only** | **bool**| When true, restrict to time off for the caller&#39;s direct reports. Callers with no direct reports receive an empty result. | [optional] [default to false] |
| **include_persons** | **bool**| When true, embed a persons map of employee display data alongside results. | [optional] [default to false] |
| **page** | **int**| The page number to retrieve. | [optional] [default to 1] |
| **page_size** | **int**| The number of items to return per page. | [optional] [default to 100] |

### Return type

[**\BhrSdk\Model\WhosOutListResponseV1**](../Model/WhosOutListResponseV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `unassignEmployeeTimeOffPolicy()`

```php
unassignEmployeeTimeOffPolicy($employee_id, $assignment_id)
```

Unassign Employee Time Off Policy

Unassigns a time off policy from an employee. The assignment stops being current as of today; nothing is deleted, and the employee's historical balances and time off requests are preserved. Because the assignment is end-dated rather than removed, a subsequent `GET` of the employee's policies still returns it, under a new ID and carrying the past `endDate`. A future-dated assignment is unassigned as of its own effective date, and because it was never in force it leaves no historical record. Unassigning also ends any other assignment the employee holds in the same time off category that is scheduled to start after the unassignment date, so that they are not re-enrolled in that category later. An assignment whose `endDate` has already passed is left unchanged: it was only ever in force up to that date, and it still contributes to historical accrual. This operation is idempotent: it returns `204` whether or not an assignment was changed, including when no assignment carries the given ID, when the ID belongs to a different employee, and when the assignment is no longer live.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The employee ID.
$assignment_id = 56; // int | The policy assignment ID.

try {
    $apiInstance->unassignEmployeeTimeOffPolicy($employee_id, $assignment_id);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->unassignEmployeeTimeOffPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The employee ID. | |
| **assignment_id** | **int**| The policy assignment ID. | |

### Return type

void (empty response body)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateEmployeeTimeOffPolicyAssignment()`

```php
updateEmployeeTimeOffPolicyAssignment($employee_id, $assignment_id, $employee_time_off_update_policy_assignment_v1): \BhrSdk\Model\EmployeeTimeOffPolicyAssignmentWithSupersededV1
```

Update Employee Time Off Policy Assignment

Updates one of an employee's time off policy assignments using JSON Merge Patch semantics: a field left out of the body keeps its current value, and at least one of `policyId` and `effectiveDate` must be present. `policyId` reassigns the employee to another policy in the same time off category; reassigning to a policy in a different category is rejected, since that is an assignment for the other category and is created with `POST`. `effectiveDate` moves the date the assignment takes effect (the accrual basis date for accruing policies); it must not precede the employee's hire date, and on an assignment that has already ended it must not pass the end date. `endDate` is server managed and not accepted. The change is recorded the way the admin UI records it: the addressed assignment is kept as an audit copy with status `SUPERSEDED` and a new assignment carrying the requested policy and effective date takes its place, so the response's `id` differs from `assignmentId` whenever something changed. The superseded assignment keeps its own dates; it is an audit copy. The employee holds at most one assignment per category at any point in time and this call keeps that true: an assignment in the category that starts on or after the new effective date and no later than this assignment's end date is archived (no longer in effect, kept as history, whether or not it had already taken effect), and the assignment that preceded this one is re-ended at the day before the new effective date. Assignments that start after this one ends are not affected. Everything the call changed, the superseded assignment included, is returned in `supersededAssignments` in its post-write state; archived assignments are not listed anywhere else. Accruals for the category are recalculated from the earliest date the change affects. A body whose values equal the assignment's current values would change nothing and is refused with `409`, as on assign. Accepts both `application/merge-patch+json` and `application/json`.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$employee_id = 56; // int | The employee ID.
$assignment_id = 56; // int | The ID of the active policy assignment to update, as returned by the list endpoint.
$employee_time_off_update_policy_assignment_v1 = new \BhrSdk\Model\EmployeeTimeOffUpdatePolicyAssignmentV1(); // \BhrSdk\Model\EmployeeTimeOffUpdatePolicyAssignmentV1

try {
    $result = $apiInstance->updateEmployeeTimeOffPolicyAssignment($employee_id, $assignment_id, $employee_time_off_update_policy_assignment_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->updateEmployeeTimeOffPolicyAssignment: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **employee_id** | **int**| The employee ID. | |
| **assignment_id** | **int**| The ID of the active policy assignment to update, as returned by the list endpoint. | |
| **employee_time_off_update_policy_assignment_v1** | [**\BhrSdk\Model\EmployeeTimeOffUpdatePolicyAssignmentV1**](../Model/EmployeeTimeOffUpdatePolicyAssignmentV1.md)|  | |

### Return type

[**\BhrSdk\Model\EmployeeTimeOffPolicyAssignmentWithSupersededV1**](../Model/EmployeeTimeOffPolicyAssignmentWithSupersededV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/merge-patch+json`, `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateTimeOffCategory()`

```php
updateTimeOffCategory($id, $time_off_update_category_v1): \BhrSdk\Model\TimeOffCategoryV1
```

Update Time Off Category

Partially updates a time off category using JSON Merge Patch semantics. Only fields present in the request body are changed. Setting `enabled` to false disables the category and removes it from payroll; disabling an already disabled category is a no-op. Changing `unit` converts every existing balance, request, and history amount for the category and requires `hoursPerDay`. Category names are unique among all of the company's categories, including disabled and deleted ones, so renaming onto a name already in use returns a 409 identifying the category that holds it. Accepts both `application/merge-patch+json` and `application/json`.  OAuth Scopes: time_off:categories.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off category ID.
$time_off_update_category_v1 = new \BhrSdk\Model\TimeOffUpdateCategoryV1(); // \BhrSdk\Model\TimeOffUpdateCategoryV1

try {
    $result = $apiInstance->updateTimeOffCategory($id, $time_off_update_category_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->updateTimeOffCategory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off category ID. | |
| **time_off_update_category_v1** | [**\BhrSdk\Model\TimeOffUpdateCategoryV1**](../Model/TimeOffUpdateCategoryV1.md)|  | |

### Return type

[**\BhrSdk\Model\TimeOffCategoryV1**](../Model/TimeOffCategoryV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/merge-patch+json`, `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateTimeOffPolicy()`

```php
updateTimeOffPolicy($id, $time_off_update_policy_v1): \BhrSdk\Model\TimeOffPolicyV1
```

Update Time Off Policy

Partially updates a time off policy using JSON Merge Patch semantics. A supplied version replaces the complete accrual schedule by archiving overlapping versions and creating a new version, matching admin Edit Schedule.  OAuth Scopes: time_off:policies.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off policy ID.
$time_off_update_policy_v1 = new \BhrSdk\Model\TimeOffUpdatePolicyV1(); // \BhrSdk\Model\TimeOffUpdatePolicyV1

try {
    $result = $apiInstance->updateTimeOffPolicy($id, $time_off_update_policy_v1);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->updateTimeOffPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off policy ID. | |
| **time_off_update_policy_v1** | [**\BhrSdk\Model\TimeOffUpdatePolicyV1**](../Model/TimeOffUpdatePolicyV1.md)|  | |

### Return type

[**\BhrSdk\Model\TimeOffPolicyV1**](../Model/TimeOffPolicyV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/merge-patch+json`, `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateTimeOffRequest()`

```php
updateTimeOffRequest($id, $time_off_update_request_v1, $return_actions): \BhrSdk\Model\TimeOffRequestV1
```

Update Time Off Request

Updates an existing time off request using JSON Merge Patch semantics: only the fields present in the body are changed, and `employeeNote` may be set to null to clear it. Accepts both `application/merge-patch+json` and `application/json`.   Editing a request whose status is REQUESTED replaces the stored request and restarts its approval workflow, so the `id` in the response differs from the id in the path. That `id` is authoritative and should replace any id the client is holding; the id that was replaced returns 410 from then on. `requestedAt` is carried over from the replaced request, and editing a request whose status is APPROVED updates it in place, so `id` and `requestedAt` are both unchanged in that case.  Changing `startDate` or `endDate` requires sending `dailyAmounts` in the same request, so the per-day breakdown always covers the stored range. Omitting it returns 422; the server does not redistribute amounts on the caller's behalf.  OAuth Scopes: time_off:requests.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 56; // int | The time off request ID.
$time_off_update_request_v1 = new \BhrSdk\Model\TimeOffUpdateRequestV1(); // \BhrSdk\Model\TimeOffUpdateRequestV1
$return_actions = false; // bool | Set to `true` to include the `_links` block naming the state transitions available to the caller for this time off request. Also accepts `1`, `yes` and `on`. Omitted from the response by default.

try {
    $result = $apiInstance->updateTimeOffRequest($id, $time_off_update_request_v1, $return_actions);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->updateTimeOffRequest: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **int**| The time off request ID. | |
| **time_off_update_request_v1** | [**\BhrSdk\Model\TimeOffUpdateRequestV1**](../Model/TimeOffUpdateRequestV1.md)|  | |
| **return_actions** | **bool**| Set to &#x60;true&#x60; to include the &#x60;_links&#x60; block naming the state transitions available to the caller for this time off request. Also accepts &#x60;1&#x60;, &#x60;yes&#x60; and &#x60;on&#x60;. Omitted from the response by default. | [optional] [default to false] |

### Return type

[**\BhrSdk\Model\TimeOffRequestV1**](../Model/TimeOffRequestV1.md)

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/merge-patch+json`, `application/json`
- **Accept**: `application/json`, `application/problem+json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateTimeOffRequestStatus()`

```php
updateTimeOffRequestStatus($request_id, $request): object
```

Update Time Off Request Status

Updates the status of an existing time off request. Valid statuses are `approved`, `denied` (or `declined`), and `canceled`. Owner/admins can approve out of turn by completing all workflow steps at once; other approvers complete only their current step. Deprecated: use the approvals, denials, or cancellations process resources under /api/v1/time-off/requests/{id} instead.  OAuth Scopes: private.mobile, time_off.write

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

// Configure API key authorization
$config = BhrSdk\Configuration::getDefaultConfiguration()
              ->setApiKey('x-api-key', 'YOUR_API_KEY');

// Or configure OAuth2 access token for authorization
// $config = BhrSdk\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');

$apiInstance = new BhrSdk\Api\TimeOffApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$request_id = 'request_id_example'; // string | The ID of the time off request to update.
$request = new \BhrSdk\Model\Request(); // \BhrSdk\Model\Request

try {
    $result = $apiInstance->updateTimeOffRequestStatus($request_id, $request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TimeOffApi->updateTimeOffRequestStatus: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **request_id** | **string**| The ID of the time off request to update. | |
| **request** | [**\BhrSdk\Model\Request**](../Model/Request.md)|  | |

### Return type

**object**

### Authorization

[basic](../../README.md#basic), [oauth](../../README.md#oauth)

### HTTP request headers

- **Content-Type**: `application/json`, `application/xml`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

# # EmployeeTimeOffBulkUnassignPolicyAssignmentsResponseV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**status** | **string** | Overall outcome. |
**operation** | **string** | The bulk operation. Always &#x60;delete&#x60;. |
**total_requested** | **int** | Number of records in the request. |
**total_processed** | **int** | Number of records that succeeded. |
**failed** | **int** | Number of records that failed. |
**errors** | [**\BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentErrorV1[]**](EmployeeTimeOffBulkUnassignPolicyAssignmentErrorV1.md) | One entry per failed record. |
**records** | [**\BhrSdk\Model\EmployeeTimeOffBulkUnassignPolicyAssignmentRecordV1[]**](EmployeeTimeOffBulkUnassignPolicyAssignmentRecordV1.md) | One entry per record that succeeded, in request order. Empty when nothing was unassigned. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

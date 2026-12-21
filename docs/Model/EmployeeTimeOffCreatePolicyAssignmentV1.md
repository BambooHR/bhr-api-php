# # EmployeeTimeOffCreatePolicyAssignmentV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**policy_id** | **int** | The id of the time off policy to assign. Must be an existing, non-deleted policy. |
**effective_date** | **\DateTime** | The date the assignment takes effect, in ISO 8601 format (YYYY-MM-DD). For accruing policies this is the accrual basis date. Must not precede the employee&#39;s hire date. Required for every policy type, including discretionary and manual policies. |

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

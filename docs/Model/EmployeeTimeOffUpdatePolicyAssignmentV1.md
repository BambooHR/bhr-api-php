# # EmployeeTimeOffUpdatePolicyAssignmentV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**policy_id** | **int** | The id of the time off policy to reassign the employee to. Must be an existing, non-deleted policy in the same time off category as the assignment being updated. The assignment keeps its effective date unless &#x60;effectiveDate&#x60; is supplied too, so the employee&#39;s history for the category is recalculated under the new policy from that date. | [optional]
**effective_date** | **\DateTime** | The new date the assignment takes effect, in ISO 8601 format (YYYY-MM-DD). For accruing policies this is the accrual basis date. Must not precede the employee&#39;s hire date, and on an assignment that has already ended must not pass its end date. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

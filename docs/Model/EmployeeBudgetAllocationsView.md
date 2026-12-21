# # EmployeeBudgetAllocationsView

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Budget allocation ID | [optional]
**employee_id** | **string** | Employee ID | [optional]
**preferred_name** | **string** | Employee preferred name | [optional]
**budget_allocations** | [**\BhrSdk\Model\BudgetAllocationView**](BudgetAllocationView.md) | Budget allocations breakdown | [optional]
**recommendations** | **int** | Number of recommendations | [optional]
**approvals** | **int** | Number of approvals | [optional]
**department_id** | **string** | Department ID | [optional]
**department_name** | **string** | Department name | [optional]
**eligible_pay** | **float** | Annualized eligible pay in cycle currency | [optional]
**is_department_owner** | **bool** | Whether the employee is their department&#39;s owner: the most senior recommender or approver for other employees in that department | [optional]
**is_slush_eligible** | **bool** | Whether the employee is a department owner with an approver or final approver role, making them eligible for slush | [optional]
**is_terminated** | **bool** | Whether the employee is terminated or inactive | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

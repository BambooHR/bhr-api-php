# # CompensationPlanningBudgetsView

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**currency_code** | **string** | Currency code | [optional]
**guidelines** | [**\BhrSdk\Model\BudgetGuidelinesView**](BudgetGuidelinesView.md) | Budget guidelines | [optional]
**employees** | [**\BhrSdk\Model\EmployeeBudgetAllocationsView[]**](EmployeeBudgetAllocationsView.md) | Employee budget allocations | [optional]
**included_compensation_types** | [**\BhrSdk\Model\CompensationPlanningCycleCompensationTypes**](CompensationPlanningCycleCompensationTypes.md) | Included compensation types | [optional]
**budgets_allocated** | **int** | Number of budgets allocated | [optional]
**cycle_status** | **string** | Status of the compensation planning cycle | [optional]
**needs_v1_migration** | **bool** | Whether the cycle needs migration from V1 | [optional]
**pool_configs** | [**\BhrSdk\Model\CompensationPlanningBudgetPoolConfigs**](CompensationPlanningBudgetPoolConfigs.md) | Pool configuration per compensation type. Disabled types are null. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

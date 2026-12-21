# # CompensationPlanningCycleChangeCommResponse

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**change_communication_message_text** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**change_communication_subject_text** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**cycle_status** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**variable_placeholders** | [**array<string,\BhrSdk\Model\CompensationPlanningCycleChangeCommResponseVariablePlaceholdersValue>**](CompensationPlanningCycleChangeCommResponseVariablePlaceholdersValue.md) | The placeholder tokens a letter body may contain, keyed by token, each with a display name and an example value. | [optional]
**has_sections** | **bool** | Whether this cycle&#39;s letter is assembled from sections. When true, the template PUT returns 409. Absent, along with sections, when the cycle does not exist or has been deleted: that response carries variablePlaceholders alone. | [optional]
**sections** | [**\BhrSdk\Model\CompensationPlanningCycleChangeCommResponseSectionsInner[]**](CompensationPlanningCycleChangeCommResponseSectionsInner.md) | The cycle&#39;s stored sections in letter order. Read-only, and empty on a cycle still using the single message. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

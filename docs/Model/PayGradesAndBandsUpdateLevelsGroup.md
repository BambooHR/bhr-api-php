# # PayGradesAndBandsUpdateLevelsGroup

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**group_id** | **int** | Compensation level group identifier. Null for a not-yet-persisted group. | [optional]
**group_name** | **string** | Street address line 1 (employerAddress). Optional; JSON null removes the value per merge-patch semantics. | [optional]
**levels** | [**\BhrSdk\Model\PayGradesAndBandsUpdateLevel[]**](PayGradesAndBandsUpdateLevel.md) | Levels within the group to create or update. Levels not included are left unchanged. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

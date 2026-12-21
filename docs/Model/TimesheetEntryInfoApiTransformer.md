# # TimesheetEntryInfoApiTransformer

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Timesheet entry ID | [optional]
**employee_id** | **int** | Employee ID | [optional]
**type** | **string** | Entry type | [optional]
**date** | **\DateTime** | Date of the timesheet | [optional]
**start** | **\DateTime** | Start time | [optional]
**end** | **\DateTime** | End time | [optional]
**timezone** | **string** | Timezone | [optional]
**hours** | **float** | Hours worked | [optional]
**note** | **string** | Note | [optional]
**project_info** | [**\BhrSdk\Model\ProjectInfoApiTransformer**](ProjectInfoApiTransformer.md) |  | [optional]
**break_info** | **object** | Break information | [optional]
**break_entry_source** | **string** | How the break was created: AUTOMATIC when the system inserted the complete break, MANUAL when a person entered it, for the whole logical break even when this entry is one fragment of it. Null when the entry is not a break. It is not the person who last edited the break and does not follow the policy&#39;s current setting. Read-only. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

# # AlertConfigurationWriteV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**bamboo_alert_id** | **int** | Identifier of the alert template this configuration is based on, taken from the &#x60;id&#x60; field of **List Alert Templates** (&#x60;list-alert-templates&#x60;). The template catalog is global rather than per-company, and an identifier that is not in the catalog is rejected. &#x60;0&#x60; is rejected as a missing value; there is no sentinel for \&quot;any alert\&quot;. |
**schedule** | **string** | How often the alert runs. | [optional] [default to 'daily']
**due_within** | **int** | How far ahead of the due date the alert fires, counted in units of &#x60;dueInterval&#x60;. Only meaningful for alert templates that track a due date. Omitted on a replace resets this to &#x60;null&#x60;. | [optional]
**due_interval** | **string** | The unit that &#x60;dueWithin&#x60; is counted in. Omitted on a replace resets this to &#x60;null&#x60;. | [optional]
**send_to_employee** | **bool** | Whether the alert should be sent to employees. | [optional] [default to true]
**send_to_manager** | **bool** | Whether the alert should be sent to managers. | [optional] [default to false]
**send_to_admin** | **bool** | Whether the alert should be sent to admins. | [optional] [default to false]
**custom_message** | **string** | Custom body text for the alert email. Limited to 1024 bytes; multibyte characters consume more than one byte each. Null uses the alert template&#39;s default body, and omitting it on a replace resets this to &#x60;null&#x60;. | [optional]
**custom_subject** | **string** | Custom subject line for the alert email. Limited to 250 bytes; multibyte characters consume more than one byte each. Null uses the alert template&#39;s default subject, and omitting it on a replace resets this to &#x60;null&#x60;. | [optional]
**group_by** | **string** | Groups the recipients of a summary-style alert by this employee attribute. Null applies no grouping, and omitting it on a replace resets this to &#x60;null&#x60;. | [optional]
**limit_training_to_required** | **bool** | Whether the training covered by a training alert should be limited to required training. | [optional] [default to true]
**run_at_time** | **string** | Time of day the alert is sent, formatted as &#x60;HH:MM:SS&#x60; and interpreted in &#x60;runAtTimeZone&#x60;. Minutes and seconds are not optional: an &#x60;HH:MM&#x60; value is rejected. Omitted on a replace resets this to &#x60;null&#x60;. | [optional]
**run_at_time_zone** | **string** | IANA time zone name that &#x60;runAtTime&#x60; is evaluated in, such as &#x60;America/Denver&#x60;. Abbreviations such as &#x60;MST&#x60; are rejected. Null evaluates &#x60;runAtTime&#x60; in the company&#39;s own time zone, and omitting it on a replace resets this to &#x60;null&#x60;. | [optional]
**include_position** | **bool** | Whether the alert should include position. | [optional] [default to false]
**include_location** | **bool** | Whether the alert should include location. | [optional] [default to false]
**filter_list_value_ids** | **int[]** | List value IDs the alert is scoped to. Accepted values are the &#x60;options[].id&#x60; values of the employee filter list fields: Department, Division, Location, Job Title, Employment Status, and Status, plus Employment Type and Team on accounts where those fields are enabled. Look the IDs up with **Account Information &gt; List List Fields** (&#x60;list-list-fields&#x60;); an ID belonging to any other list field is rejected. An empty array leaves the alert unscoped, and omitting it on a replace clears all list-value scoping. This is the only recipient-scoping property the API stores. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)

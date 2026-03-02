import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, RichText } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

registerBlockType('custom/progress-bar', {
	title: __('Progress Bar'),
	icon: 'chart-bar',
	category: 'widgets',
	attributes: {
		label: {
			type: 'string',
			default: __('Label'),
		},
		value: {
			type: 'number',
			default: 50,
		},
	},

	edit: ({ attributes, setAttributes }) => {
		const { label, value } = attributes;
		const blockProps = useBlockProps();

		return (
			<div {...blockProps} className="progress-bar-item">
				<div className="progress-label">
					<RichText
						tagName="span"
						value={label}
						onChange={(newLabel) => setAttributes({ label: newLabel })}
						placeholder={__('Enter Label...')}
					/>
					<span className="progress-value">{value}%</span>
				</div>
				<div className="progress-track">
					<div className="progress-fill" style={{ width: `${value}%` }}></div>
				</div>
				<input
					type="range"
					min="0"
					max="100"
					value={value}
					onChange={(e) => setAttributes({ value: parseInt(e.target.value) })}
				/>
			</div>
		);
	},

	save: ({ attributes }) => {
		const { label, value } = attributes;
		const blockProps = useBlockProps.save();

		return (
			<div {...blockProps} className="progress-bar-item">
				<div className="progress-label">
					<span>{label}</span>
					<span className="progress-value">{value}%</span>
				</div>
				<div className="progress-track">
					<div className="progress-fill" data-value={value} style={{ width: "0%" }}></div>
				</div>
			</div>
		);
	},
});

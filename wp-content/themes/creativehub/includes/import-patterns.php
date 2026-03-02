<?php 
/**
 * Help for importing multiple patterns.
 *
 * Steps to import patterns:
 * 1. Create a "pattern-import" folder in your theme directory.
 * 2. Add the JSON files for import into this folder.
 * 3. Run the URL for importing patterns: https://website-url/?import_patterns=true
 */

class BlockPatternImporter {
	public function __construct() {
		add_action('init', [$this, 'import_block_patterns_as_wp_block']);
	}

	public function import_block_patterns_as_wp_block() {
		// Check for a custom query parameter to trigger the import
		if (isset($_GET['import_patterns']) && $_GET['import_patterns'] === 'true') {
			$pattern_directory = get_stylesheet_directory() . '/pattern-import/';
			$pattern_files = glob($pattern_directory . '*.json');

			if (empty($pattern_files)) {
				error_log('No pattern files found in: ' . $pattern_directory);
				return;
			}

			// Retrieve the list of already imported files from the options table
			$imported_files = get_option('imported_block_patterns', array());

			foreach ($pattern_files as $pattern_file) {
				// Skip the file if it has already been imported
				if (in_array(basename($pattern_file), $imported_files)) {
					error_log('File ' . basename($pattern_file) . ' already imported. Skipping.');
					continue;
				}

				$content = file_get_contents($pattern_file);
				if ($content === false) {
					error_log('Failed to read file: ' . $pattern_file);
					continue;
				}

				$pattern_data = json_decode($content, true);
				if (json_last_error() !== JSON_ERROR_NONE) {
					error_log('JSON error in file ' . $pattern_file . ': ' . json_last_error_msg());
					continue;
				}

				if (isset($pattern_data['title'], $pattern_data['content'])) {
					$post_data = array(
						'post_title'   => wp_strip_all_tags($pattern_data['title']),
						'post_content' => $pattern_data['content'],
						'post_status'  => 'publish',
						'post_type'    => 'wp_block',
						'meta_input'   => array(
							'_wp_block_type' => 'core/block',
							'wp_pattern_sync_status' => $pattern_data['syncStatus'] // Set the sync status to "Not synced"
						),
					);

					// Insert the post into the database
					$post_id = wp_insert_post($post_data);

					if (is_wp_error($post_id)) {
						error_log('Failed to insert post for file ' . $pattern_file . ': ' . $post_id->get_error_message());
					} else {
						error_log('Successfully inserted post ID ' . $post_id . ' for file ' . $pattern_file);
						// Add the successfully imported file to the list
						$imported_files[] = basename($pattern_file);
						update_option('imported_block_patterns', $imported_files);
					}
				} else {
					error_log('Pattern data missing title or content in file: ' . $pattern_file);
				}
			}

			// Optionally, you can stop the script after import to avoid running the import logic further
			wp_redirect(home_url());
			exit;
		}
	}
}

// Instantiate the class
new BlockPatternImporter();

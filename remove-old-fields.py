#!/usr/bin/env python3
import os
import re
import glob

# Directory paths
APP_DIR = "app"
RESOURCES_DIR = "resources"

def comment_out_line(line):
    """Add // comment to a line"""
    if line.strip() and not line.strip().startswith('//'):
        indent = len(line) - len(line.lstrip())
        return ' ' * indent + '// ' + line.lstrip()
    return line

def process_file(filepath):
    """Process a single file to remove/comment out old fields"""
    try:
        with open(filepath, 'r', encoding='utf-8') as f:
            content = f.read()
        
        original_content = content
        modified = False
        
        # Patterns untuk field yang harus dihapus/dicomment
        patterns_to_comment = [
            # created_by assignments
            r"'created_by'\s*=>\s*.*?,",
            r'"created_by"\s*=>\s*.*?,',
            r'\$.*->created_by\s*=\s*.*;',
            
            # updated_by assignments  
            r"'updated_by'\s*=>\s*.*?,",
            r'"updated_by"\s*=>\s*.*?,',
            r'\$.*->updated_by\s*=\s*.*;',
            
            # dinas_id in validation (but keep as comment for reference)
            r"'dinas_id'\s*=>\s*'required\|exists:dinas,id'",
            r'"dinas_id"\s*=>\s*"required\|exists:dinas,id"',
            
            # dinas_id in where clauses
            r"->where\('dinas_id',.*?\)",
            r'->where\("dinas_id",.*?\)',
            
            # dinas_id in fillable
            r"'dinas_id',",
            r'"dinas_id",',
        ]
        
        lines = content.split('\n')
        new_lines = []
        
        for line in lines:
            line_modified = False
            for pattern in patterns_to_comment:
                if re.search(pattern, line) and not line.strip().startswith('//'):
                    # Comment out this line
                    new_lines.append(comment_out_line(line) + ' // TODO: Field removed from migration')
                    line_modified = True
                    modified = True
                    break
            
            if not line_modified:
                new_lines.append(line)
        
        if modified:
            new_content = '\n'.join(new_lines)
            with open(filepath, 'w', encoding='utf-8') as f:
                f.write(new_content)
            print(f"✓ Modified: {filepath}")
            return True
        
        return False
        
    except Exception as e:
        print(f"✗ Error processing {filepath}: {e}")
        return False

def main():
    print("="*60)
    print("Removing references to deleted fields:")
    print("- created_by")
    print("- updated_by")  
    print("- dinas_id")
    print("="*60)
    print()
    
    # Find all PHP files
    php_files = []
    php_files.extend(glob.glob(f"{APP_DIR}/**/*.php", recursive=True))
    php_files.extend(glob.glob(f"{RESOURCES_DIR}/**/*.php", recursive=True))
    
    modified_count = 0
    total_files = len(php_files)
    
    print(f"Processing {total_files} PHP files...")
    print()
    
    for filepath in php_files:
        if process_file(filepath):
            modified_count += 1
    
    print()
    print("="*60)
    print(f"Summary: Modified {modified_count} out of {total_files} files")
    print("="*60)
    print()
    print("Next steps:")
    print("1. Review commented lines with // TODO: Field removed from migration")
    print("2. Update logic to use unit_kerja_id instead of dinas_id where needed")
    print("3. Remove created_by/updated_by completely or use audit logging")
    print("4. Test all functionality")

if __name__ == "__main__":
    main()


# Class to design the snake
class Snake:
    def __init__(self, body_size, canvas, SPACE_SIZE, Color): 
        self.body_size = body_size 
        self.coordinates = [] 
        self.squares = [] 
  
        for i in range(0, body_size): 
            self.coordinates.append([0, 0]) 
  
        for x, y in self.coordinates: 
            square = canvas.create_rectangle( 
                x, y, x + SPACE_SIZE, y + SPACE_SIZE,  
                      fill=Color, tag="snake") 
            self.squares.append(square)
            
  